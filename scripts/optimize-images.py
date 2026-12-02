#!/usr/bin/env python3
"""
Resize vehicle/marketing images and write WebP siblings next to JPG/PNG sources.

Usage (from repo root):
  pip install -r scripts/requirements.txt
  python scripts/optimize-images.py
  python scripts/optimize-images.py --dry-run
  python scripts/optimize-images.py --max-width 1200 --jpeg-quality 82 --webp-quality 80
"""

from __future__ import annotations

import argparse
import sys
from pathlib import Path

from PIL import Image, ImageOps

IMAGE_SUFFIXES = {'.jpg', '.jpeg', '.png', '.JPG', '.JPEG', '.PNG'}
SKIP_SUFFIXES = {'.webp', '.gif', '.svg', '.ico'}


def repo_root() -> Path:
	return Path(__file__).resolve().parent.parent


def iter_images(roots: list[Path]) -> list[Path]:
	files: list[Path] = []
	for root in roots:
		if not root.is_dir():
			continue
		for path in root.rglob('*'):
			if not path.is_file():
				continue
			if path.suffix in SKIP_SUFFIXES:
				continue
			if path.suffix in IMAGE_SUFFIXES:
				files.append(path)
	return sorted(files)


def optimize_one(
	path: Path,
	max_width: int,
	jpeg_quality: int,
	webp_quality: int,
	dry_run: bool,
) -> tuple[int, int, int]:
	before = path.stat().st_size
	webp_path = path.with_suffix('.webp')

	with Image.open(path) as im:
		im = ImageOps.exif_transpose(im)
		if im.width > max_width:
			ratio = max_width / im.width
			new_size = (max_width, max(1, int(im.height * ratio)))
			im = im.resize(new_size, Image.Resampling.LANCZOS)

		if dry_run:
			return before, before, 0

		if path.suffix.lower() in {'.jpg', '.jpeg'}:
			if im.mode in ('RGBA', 'P'):
				im = im.convert('RGB')
			im.save(
				path,
				'JPEG',
				quality=jpeg_quality,
				optimize=True,
				progressive=True,
			)
		elif path.suffix.lower() == '.png':
			im.save(path, 'PNG', optimize=True)

		webp_im = im.convert('RGB') if im.mode in ('RGBA', 'P') else im
		webp_im.save(webp_path, 'WEBP', quality=webp_quality, method=6)

	after = path.stat().st_size
	webp_size = webp_path.stat().st_size
	return before, after, webp_size


def main() -> int:
	parser = argparse.ArgumentParser(description='Optimize car rental site images.')
	parser.add_argument('--max-width', type=int, default=1200)
	parser.add_argument('--jpeg-quality', type=int, default=82)
	parser.add_argument('--webp-quality', type=int, default=80)
	parser.add_argument('--dry-run', action='store_true')
	parser.add_argument(
		'--paths',
		nargs='*',
		default=['img/cars', 'img'],
		help='Directories relative to repo root (default: img/cars img)',
	)
	args = parser.parse_args()

	root = repo_root()
	roots = [root / p for p in args.paths]
	images = iter_images(roots)

	if not images:
		print('No images found.', file=sys.stderr)
		return 1

	total_before = 0
	total_after = 0
	total_webp = 0

	print(f"{'DRY RUN — ' if args.dry_run else ''}Processing {len(images)} file(s)...")
	for path in images:
		rel = path.relative_to(root)
		try:
			before, after, webp = optimize_one(
				path,
				args.max_width,
				args.jpeg_quality,
				args.webp_quality,
				args.dry_run,
			)
		except OSError as exc:
			print(f"  SKIP {rel}: {exc}")
			continue

		total_before += before
		total_after += after
		total_webp += webp
		saved = before - after
		print(
			f"  {rel}: {before / 1024:.0f} KiB -> {after / 1024:.0f} KiB"
			f"{' (no write)' if args.dry_run else f' + webp {webp / 1024:.0f} KiB'}"
			f"{f', saved {saved / 1024:.0f} KiB' if saved > 0 and not args.dry_run else ''}"
		)

	print(
		f"\nOriginals: {total_before / 1024 / 1024:.1f} MiB -> {total_after / 1024 / 1024:.1f} MiB"
	)
	if not args.dry_run:
		print(f"WebP total: {total_webp / 1024 / 1024:.1f} MiB ({len(images)} files)")
	return 0


if __name__ == '__main__':
	raise SystemExit(main())