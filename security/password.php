<?php

function hash_user_password(string $plainPassword): string
{
	return password_hash($plainPassword, PASSWORD_DEFAULT);
}

/**
 * Verify password against stored hash; accepts legacy SHA-1 hashes from the original app.
 */
function verify_user_password(string $plainPassword, string $storedHash): bool
{
	if (password_verify($plainPassword, $storedHash)) {
		return true;
	}
	return hash_equals(sha1($plainPassword), $storedHash);
}

/**
 * Upgrade legacy SHA-1 password to bcrypt after a successful login.
 */
function upgrade_password_hash_if_legacy(PDO $conn, int $userId, string $plainPassword, string $storedHash): void
{
	if (password_get_info($storedHash)['algo'] !== 0) {
		return;
	}
	if (!hash_equals(sha1($plainPassword), $storedHash)) {
		return;
	}
	$newHash = hash_user_password($plainPassword);
	$update = $conn->prepare('UPDATE user SET password = :password WHERE userID = :userID');
	$update->bindValue(':password', $newHash);
	$update->bindValue(':userID', $userId, PDO::PARAM_INT);
	$update->execute();
}