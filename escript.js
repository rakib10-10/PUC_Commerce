var buyNowButtons = document.querySelectorAll('.btn-buy-now');

for (var i = 0; i < buyNowButtons.length; i++) {
    buyNowButtons[i].addEventListener('click', function () {
        // Simulate adding an item to the cart, update badge count
        var currentCount = parseInt(document.querySelector(".cart-count").textContent);
        currentCount++;  // Increment by 1
        document.querySelector(".cart-count").textContent = currentCount;
    });
}