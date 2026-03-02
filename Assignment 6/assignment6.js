// Joshua Ciffer IT202 Assignment 6
document.addEventListener("DOMContentLoaded", function() {
    const input = document.getElementById("input");
    const heading = document.getElementById("heading");
    input.addEventListener("mouseover", function() {
        heading.style.visibility = "visible";
    });
    input.addEventListener("mouseout", function() {
        heading.style.visibility = "hidden";
    });
});