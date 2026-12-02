
window.onload = () => {
    datumFun();
    console.log('php radi');
    document.querySelectorAll('.navbar-burger').forEach((burger) => {
        burger.addEventListener('click', () => {
            const targetId = burger.dataset.target;
            const menu = document.getElementById(targetId);
            if (!menu) return;
            const open = menu.classList.toggle('is-active');
            burger.classList.toggle('is-active', open);
            burger.setAttribute('aria-expanded', open ? 'true' : 'false');
        });
    });
    let count = 0;
    const loginRegisteButtons = document.getElementById('loginRegisterButtons');
    // let dataUserLoggedIn = true;
    // if(dataUserLoggedIn === true){
    // const getLoggedINLS = localStorage.getItem('LoggedIN');
    if(localStorage.getItem('LoggedIN') === 'true'){
        console.log("ulogovan korisnik");
        $('#loginRegisterButtons').html(`<div class="buttons ReLoButtons">
                <a href="account.php"><button type="button" class="button">Account</button></a>
              </div>`);
    }
    function datumFun() {
        /* Footer Cursor mark is icon-only; title/aria-label set in HTML */
    }


    // if (window.location.pathname == '/products.php' || window.location.pathname == '/Products.html') {
    // } //if products.php

    if (window.location.pathname == '/cart.html') {

        $.ajax('/data/products.json', {
            method: "GET",
            dataType: "json",
            success: allProducts => {
                cart(allProducts);

            } //success
        });

        function cart(data) { //cros refference of all producsts there are in JSON file with those ID that have been selected

            let getLSproducts = localStorage.getItem("Product");
            var dataLS = JSON.parse(getLSproducts);
            try{
                document.getElementById('cartAncher').innerHTML = `<span class="icon is-medium">
              <i class="fa fa-cart-arrow-down"></i>
          </span><p class="korpaBroj">${dataLS.length}</p>`;
            }catch {}
            var producstsInCart = [];
            var cartHtml = '<table  class="center">';
            var price = 0;
            if (dataLS) {
                for (var indexData = 0; indexData < dataLS.length; indexData++) {
                    producstsInCart = data.filter(x => x.id === dataLS[indexData]);
                    producstsInCart.forEach(ls => {
                        cartHtml += `
              <tr >
                <td class="verticalLine">Product ID: ${ls.id} </td>
                <td class="verticalLine">Name: ${ls.name} </td>
                <td>Price: $${ls.numKeys} </td>
              </tr>`;
                        price += ls.numKeys;
                    });
                }

                cartHtml += `</table><div class="control center-column">
      </div>
      <div class="column abcd" id="priceCart">
       Price for all products combined is: $${price},   number of chosen products: ${indexData}
      </div><hr class="devider"><div class="control center-column"><button class="button" id="clearLSData" >Clear All</button></div>`;
                document.getElementById('localStorageCart').innerHTML = cartHtml;
                // document.getElementById('priceCart').innerHTML = `Price for all products combined is: $${price},   number of chosen products: ${indexData}`;
            };

            try {
                const cartBorder = $('tr');
                let len = cartBorder.length - 1;

                cartBorder[len].style.border = "0px solid white";
            } catch {}
            try {
                document.querySelector('#clearLSData').addEventListener('click', () => {
                    localStorage.clear();
                    document.getElementById('localStorageCart').innerHTML = `<main class="hero-body center" id="emptyCart">
        <div id="grid" style="width: 768px;">
          <div id="a" class="center-column has-text-centered subtitle sumPrice">
                  <h2 class="title is-2 white ">Cart is empty</h2><br>
                  <p class='content is-medium'>Plese click 'Add to cart' button on desired products</p>
          </div> </div>  </main>`;
                });
            } catch{ }
        };///for
    };//if cart.html
    // if (window.location.pathname == '/contact.html' || window.location.pathname == '/Contact.html') {
    //   $.ajax({
    //     url: 'https://api.ipify.org?format=json',
    //     method: "get",
    //     dataType: "json",
    //     timeout: 3100,
    //     complete: data => {
    //       try {
    //         let l = JSON.stringify(data).split(`:\"`);
    //         let lo = l[2].split(`\"`);
    //         document.cookie = `IP=${lo[0]}`;
    //       } catch {}
    //     },
    //     error: function (error, xhr, status) {
    //       swal("Please disable adblocker", "In order to login, please disable adblocker", "error");
    //     }
    //   });
    //    /// na onLoad stranice se brisu podaci ranije upisano iz forme;


    // } //if contact


}; //document.ready