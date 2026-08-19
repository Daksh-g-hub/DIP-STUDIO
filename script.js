document.addEventListener("DOMContentLoaded", function () {

    const operation = document.querySelector("select[name='operation']");
    const parameterBoxes = document.querySelectorAll(".param-box");

    function updateParameters() {

        parameterBoxes.forEach(box => {
            box.style.display = "none";
        });

        if (operation.value === "rotate") {
            document.getElementById("rotate-box").style.display = "block";
        }

        if (operation.value === "resize") {
            document.getElementById("resize-box").style.display = "block";
}

        if(operation.value === "gaussian"){
    document.getElementById("gaussian-box").style.display = "block";
}

        if(operation.value === "brightness"){
    document.getElementById("brightness-box").style.display = "block";
}

        if (operation.value === "binary") {
            document.getElementById("binary-box").style.display = "block";
}
    }

    operation.addEventListener("change", updateParameters);

    // Show correct parameter box on initial page load
    updateParameters();
    //brightness
    const slider = document.getElementById("brightnessSlider");
const value = document.getElementById("brightnessValue");

if (slider && value) {
    slider.oninput = function () {
        value.innerHTML = this.value;
    };
}

    //binary
    const thresholdSlider = document.getElementById("thresholdSlider");
const thresholdValue = document.getElementById("thresholdValue");

if (thresholdSlider && thresholdValue) {
    thresholdSlider.oninput = function () {
        thresholdValue.innerHTML = this.value;
    };
}
});
const imageInput = document.getElementById("image");
const fileName = document.getElementById("file-name");

if(imageInput){

    imageInput.addEventListener("change", function(){

        if(this.files.length > 0){

            fileName.textContent =
            "Selected: " + this.files[0].name;

        }

    });

}