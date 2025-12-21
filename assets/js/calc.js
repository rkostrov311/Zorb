document.addEventListener("DOMContentLoaded", () => {

    /* ===== TIME CHECK (+2 HOURS, EUROPE/RIGA) ===== */
    function zorbNowLV() {
        return new Date(
            new Date().toLocaleString("en-US", { timeZone: "Europe/Riga" })
        );
    }

    function zorbIsTimeAllowed(dateStr, timeStr) {
        if (!dateStr || !timeStr) return false;
        const [day, month, year] = dateStr.split("/");
        const booking = new Date(`${year}-${month}-${day} ${timeStr}`);
        const now = zorbNowLV();
        return (booking - now) / 60000 >= 120;
    }
    /* ============================================= */

    const termsCheckbox = document.getElementById("terms");
    const depositBlock = document.querySelector('.deposit');
    const steps = document.querySelectorAll(".owl-item");
    const nextButton = document.getElementById("calc-next");
    const prevButton = document.getElementById("calc-prev");
    const sendButton = document.getElementById("calc-submit");
    const calcSquare = document.querySelector(".calc_square");
    const setTypeElement = document.querySelector(".set-type");
    const setTimeElement = document.querySelector(".set-time");
    const setDateElement = document.querySelector(".set-date");
    const setPeopleElement = document.querySelector(".set-people");
    const totalAmountElements = document.querySelectorAll("#total-price");
    const setOptionsElement = document.querySelector(".set-options");
    const personInput = document.querySelector(".select-people");
    const timeInput = document.querySelector("#time");
    const dateInput = document.querySelector("#date");
    const owlStage = document.querySelector(".owl-stage");
    const quizContainer = document.querySelector(".quiz");
    const paymentMethodSelect = document.querySelector("#payment-method");
    const checkboxes = document.querySelectorAll(
        'input[type="checkbox"][data-group="extras"], input[type="checkbox"][data-group="venue-options"]'
    );

    const costPerPerson = parseFloat(quizContainer.dataset.price) || 0;
    let currentStep = 0;
    let isUpdatingFromScript = false;

    const flatpickrInstance = flatpickr("#date", {
        dateFormat: "d/m/Y",
        defaultDate: "today",
        allowInput: true,
        onChange: function (selectedDates) {
            updateSummary();
            updateUnavailableTimes?.(selectedDates);
        }
    });

    const updateVenueType = () => {
        const selectedRadio = document.querySelector('input[name="type"]:checked');
        if (selectedRadio) {
            setTypeElement.textContent = selectedRadio.value.trim();
        }
    };

    const updateTotalAmount = () => {
        const numberOfPersons = parseInt(personInput.value) || 1;
        let totalAmount = numberOfPersons * costPerPerson;

        const selectedVenue = document.querySelector('input[name="type"]:checked');
        if (selectedVenue) {
            const label = selectedVenue.closest(".radio-item")?.querySelector(".row-price");
            totalAmount += label ? parseFloat(label.textContent) || 0 : 0;
        }

        checkboxes.forEach((checkbox) => {
            if (checkbox.checked) {
                const label = checkbox.nextElementSibling;
                const price = parseFloat(label?.querySelector("span")?.textContent) || 0;
                if (label?.dataset.transfer === "1") {
                    totalAmount += numberOfPersons <= 8 ? 50 : numberOfPersons * 10;
                } else {
                    totalAmount += price;
                }
            }
        });

        const multiplier = parseFloat(paymentMethodSelect.value) / 100 || 1;
        const finalAmount = (totalAmount * multiplier).toFixed(2);

        document.querySelector("#final-price").textContent = finalAmount;
        document.querySelector("#preview-price").textContent = totalAmount.toFixed(2);

        totalAmountElements.forEach(el => el.textContent = finalAmount);
    };

    const updateSelectedOptions = () => {
        const selected = Array.from(checkboxes)
            .filter(c => c.checked)
            .map(c => c.value.trim());
        setOptionsElement.textContent = selected.join(", ");
    };

    const updateSummary = () => {
        const date = dateInput.value;
        const time = timeInput.value;
        if (!date || !time) return;

        setDateElement.textContent = date;
        setTimeElement.textContent = time;
        setPeopleElement.textContent = personInput.value;
    };

    const validateStep = (step) => {

        if (step === 2) {
            if (!zorbIsTimeAllowed(dateInput.value, timeInput.value)) {
                alert("Нельзя бронировать менее чем за 2 часа");
                return false;
            }
            steps[step].classList.add("completed");
            return true;
        }

        const inputs = steps[step].querySelectorAll("input, select");
        let valid = true;

        inputs.forEach(input => {
            if (input.required && !input.value.trim()) {
                input.classList.add("error");
                valid = false;
            } else {
                input.classList.remove("error");
            }
        });

        return valid;
    };

    const updateStep = () => {
        steps.forEach((s, i) => s.classList.toggle("active", i === currentStep));
        prevButton.classList.toggle("disabled", currentStep === 0);
        nextButton.style.display = currentStep === steps.length - 1 ? "none" : "flex";
        sendButton.style.display = currentStep === steps.length - 1 ? "flex" : "none";

        depositBlock.style.display = currentStep === 4 ? "none" : "flex";
    };

    nextButton.addEventListener("click", () => {
        if (validateStep(currentStep)) {
            currentStep++;
            updateStep();
        }
    });

    prevButton.addEventListener("click", () => {
        if (currentStep > 0) {
            currentStep--;
            updateStep();
        }
    });

    sendButton.addEventListener("click", sendOrder);

    personInput.addEventListener("change", updateTotalAmount);
    paymentMethodSelect.addEventListener("change", updateTotalAmount);
    checkboxes.forEach(c => c.addEventListener("change", updateTotalAmount));

    updateStep();
    updateTotalAmount();
});
