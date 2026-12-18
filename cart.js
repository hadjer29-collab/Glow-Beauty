// 1. Confirm before removing a product
const removeForms = document.querySelectorAll(".remove-form");

removeForms.forEach(function(form) {
    form.addEventListener("submit", function(event) {
        const confirmed = confirm(
            "Are you sure you want to remove this product?"
        );

        if (!confirmed) {
            event.preventDefault();
        }
    });
});


// 2. Confirm before clearing the cart
const clearForm = document.querySelector(".clear-form");

if (clearForm) {
    clearForm.addEventListener("submit", function(event) {
        const confirmed = confirm(
            "Are you sure you want to clear your cart?"
        );

        if (!confirmed) {
            event.preventDefault();
        }
    });
}


// 3. Check quantity before submitting
const quantityInputs = document.querySelectorAll(
    'input[name="quantity"]'
);

quantityInputs.forEach(function(input) {

    input.addEventListener("change", function() {

        const min = Number(input.min);
        const max = Number(input.max);
        const value = Number(input.value);

        if (value < min || !Number.isInteger(value)) {
            input.value = min;
            alert("Please enter a valid quantity.");
        }

        else if (value > max) {
            input.value = max;
            alert("Sorry, the available stock is limited.");
        }

    });

});