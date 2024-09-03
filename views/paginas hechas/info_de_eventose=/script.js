document.addEventListener("DOMContentLoaded", function() {
    const quantityInputs = document.querySelectorAll(".ticket-quantity");
    quantityInputs.forEach(input => {
        input.addEventListener("input", updateTotal);
    });

    function updateTotal() {
        let row = this.closest("tr");
        let price = parseInt(this.dataset.price);
        let quantity = parseInt(this.value);
        let totalCell = row.querySelector(".ticket-total");
        totalCell.textContent = `$${(price * quantity).toLocaleString()}`;
    }
});
