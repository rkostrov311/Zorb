document.addEventListener("DOMContentLoaded", () => {
    const termsCheckbox = document.getElementById("terms");
    const depositBlock = document.querySelector('.deposit')
    const steps = document.querySelectorAll(".owl-item");
    const nextButton = document.getElementById("calc-next");
    const prevButton = document.getElementById("calc-prev");
    const sendButton = document.getElementById("calc-submit");
    const calcSquare = document.querySelector(".calc_square"); // Элемент calc_square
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
        'input[type="checkbox"][data-group="extras"]'
    );
    const costPerPerson = parseFloat(quizContainer.dataset.price) || 0;
    let currentStep = 0;
    let isUpdatingFromScript = false;

    let flatpickrInstance = flatpickr("#date", {
        dateFormat: "d/m/Y",
        defaultDate: "today",
        allowInput: true,
        onChange: function(selectedDates, dateStr) {
            updateSummary(); // вызывать только при ручном изменении
            updateUnavailableTimes(selectedDates)
        }
    });



    const updateVenueType = () => {
        const selectedRadio = document.querySelector('input[name="type"]:checked');
        if (selectedRadio) {
            setTypeElement.textContent = selectedRadio.value.trim();
        }
    };

    const scrollToActiveCard = () => {
        const activeStep = document.querySelector(".owl-item.active");
        if (activeStep) {
            activeStep.scrollIntoView({
                behavior: "smooth", // Анимация прокрутки
                block: "center", // Центрирование карточки в контейнере
                inline: "center", // Для горизонтальной прокрутки (если используется)
            });
        }
    };

    // const updateTotalAmount = () => {
    //     const numberOfPersons = parseInt(personInput.value) || 1;
    //     let totalAmount = numberOfPersons * costPerPerson;
    //
    //     checkboxes.forEach((checkbox) => {
    //         if (checkbox.checked) {
    //             const extraCost = parseFloat(checkbox.nextElementSibling.querySelector("span").textContent);
    //             totalAmount += extraCost;
    //         }
    //     });
    //
    //     // Полная сумма (100%) и депозит (20%)
    //     const fullAmount = totalAmount; // 100%
    //     const depositAmount = totalAmount * 0.2; // 20%
    //
    //
    //     // Обновляем значения на странице
    //     document.querySelector("#total-price").textContent = fullAmount.toFixed(2);
    //     document.querySelector("#deposit-price").textContent = depositAmount.toFixed(2);
    //     document.querySelector("#final-price").textContent = depositAmount.toFixed(2);
    //
    //     // Учитываем выбранный метод оплаты
    //     const paymentMultiplier = parseFloat(paymentMethodSelect.value) || 1;
    //     const finalAmount = totalAmount * paymentMultiplier;
    //
    //     totalAmountElements.forEach((element) => {
    //         element.textContent = fullAmount.toFixed(2);
    //     });
    // };

    const updateTotalAmount = () => {
        const numberOfPersons = parseInt(personInput.value) || 1;
        let totalAmount = numberOfPersons * costPerPerson;

        // Добавляем стоимость выбранного типа площадки (2-й шаг)
        const selectedVenue = document.querySelector('input[name="type"]:checked');
        if (selectedVenue) {
            const label = selectedVenue.closest(".radio-item").querySelector(".row-price"); // Находим span с ценой
            const venueCost = label ? parseFloat(label.textContent) : 0;
            totalAmount += venueCost;
        }

        // Собираем все чекбоксы с 2-го и 3-го шагов
        const allOptionCheckboxes = document.querySelectorAll(
            'input[type="checkbox"][data-group="extras"], input[type="checkbox"][data-group="venue-options"]'
        );

        // Обрабатываем стоимость опций
        allOptionCheckboxes.forEach((checkbox) => {
            if (checkbox.checked) {
                const label = checkbox.nextElementSibling;
                const extraCost = parseFloat(label.querySelector("span").textContent) || 0;

                // Проверяем, является ли это трансфером (если data-transfer="1")
                if (label.dataset.transfer === "1") {
                    if (numberOfPersons <= 8) {
                        totalAmount += 50; // Фиксированная цена 50€
                    } else if (numberOfPersons > 8 && numberOfPersons <= 20) {
                        totalAmount += numberOfPersons * 10; // 10€ за человека
                    }
                } else {
                    totalAmount += extraCost; // Обычная дополнительная опция
                }
            }
        });

        // Полная сумма (100%) и депозит (20%)
        const fullAmount = totalAmount.toFixed(2); // 100%
        const depositAmount = (totalAmount * 0.2).toFixed(2); // 20%

        // Получаем коэффициент метода оплаты (1 для 100%, 0.2 для 20%)
        const paymentMultiplier = parseFloat(paymentMethodSelect.value) / 100 || 1;
        const finalAmount = (totalAmount * paymentMultiplier).toFixed(2);

        // Обновляем все элементы на странице
        document.querySelector("#em-price").textContent = fullAmount + ' €'; // Полная сумма
        document.querySelector("#preview-price").textContent = fullAmount; // Полная сумма
        // document.querySelector("#deposit-price").textContent = depositAmount; // Депозитная сумма
        document.querySelector("#final-price").textContent = finalAmount; // Итоговая сумма с учетом метода оплаты



        totalAmountElements.forEach((element) => {
            element.textContent = finalAmount;
        });
    };

// Обновляем стоимость при изменении количества людей
    personInput.addEventListener("change", updateTotalAmount);

// Обновляем стоимость при изменении выбора типа площадки (2-й шаг)
    document.querySelectorAll('input[name="type"]').forEach((radio) => {
        radio.addEventListener("change", updateTotalAmount);
    });

// Обновляем стоимость при изменении чекбоксов (включая трансфер)
    document.querySelectorAll(
        'input[type="checkbox"][data-group="extras"], input[type="checkbox"][data-group="venue-options"]'
    ).forEach((checkbox) => {
        checkbox.addEventListener("change", updateTotalAmount);
    });




    const updateSelectedOptions = () => {
        const selectedOptions = Array.from(checkboxes)
            .filter((checkbox) => checkbox.checked)
            .map((checkbox) => checkbox.value.trim());

        setOptionsElement.textContent = selectedOptions.length
            ? selectedOptions.join(", ")
            : "";
    };

    const updateSummary = () => {
        const selectedTime = timeInput.value;
        const selectedDate = dateInput.value;

        if (selectedDate && selectedTime) {
            const [day, month, year] = selectedDate.split("/");
            const [hour, minute] = selectedTime.split(":");

            const dateObj = new Date(`${year}-${month}-${day}T${hour}:${minute}:00`);
            dateObj.setHours(dateObj.getHours() + 3);

            if (dateObj.getHours() >= 21) {
                dateObj.setDate(dateObj.getDate() + 1);
                dateObj.setHours(8, 0);
            }

            const formattedDate = new Intl.DateTimeFormat("ru-RU", {
                day: "numeric",
                month: "long",
                year: "numeric"
            }).format(dateObj);

            const formattedTime = dateObj.toTimeString().slice(0, 5);

            setDateElement.textContent = formattedDate;
            setTimeElement.textContent = formattedTime;

            // Обновляем поле date вручную, без вызова setDate (чтобы избежать stack overflow)
            const newDay = String(dateObj.getDate()).padStart(2, '0');
            const newMonth = String(dateObj.getMonth() + 1).padStart(2, '0');
            const newYear = dateObj.getFullYear();

            const newDateStr = `${newDay}/${newMonth}/${newYear}`;

            // 🔐 Обновим значение инпута без триггера flatpickr
            isUpdatingFromScript = true;
            dateInput.value = newDateStr;
            flatpickrInstance.setDate(newDateStr, false); // второй аргумент false = не триггерить onChange
            isUpdatingFromScript = false;
        }
    };


window.updateSummary = updateSummary;



    //
    // const updateSummary = () => {
    //     const selectedTime = timeInput.value;
    //     setTimeElement.textContent = selectedTime;
    //
    //     const selectedDate = dateInput.value;
    //     if (selectedDate) {
    //         const [day, month, year] = selectedDate.split("/");
    //         const date = new Date(`${year}-${month}-${day}`);
    //         const formattedDate = new Intl.DateTimeFormat("en-GB", {
    //             day: "numeric",
    //             month: "long",
    //             year: "numeric",
    //         }).format(date);
    //         setDateElement.textContent = formattedDate;
    //     }
    //
    //     const selectedPeople = personInput.value;
    //     setPeopleElement.textContent = selectedPeople;
    // };
    const moveCalcSquare = () => {
        const activeStep = document.querySelector(".owl-item.active");
        if (activeStep && calcSquare && owlStage) {
            // Получаем размеры и положение активного шага
            const activeRect = activeStep.getBoundingClientRect();
            const stageRect = owlStage.getBoundingClientRect();
            const offsetX = activeRect.left - stageRect.left;

            // Обновляем размеры и позицию calcSquare
            calcSquare.style.width = `${activeRect.width + 10}px`;
            calcSquare.style.height = `${activeRect.height + 20}px`;
            calcSquare.style.transform = `translateX(${offsetX}px) translateY(-50%)`;

            // Устанавливаем высоту owl-stage
            // owlStage.style.height = `${activeStep.offsetHeight}px`;
        }
    };



    const validateStep = (step) => {
        const inputs = steps[step].querySelectorAll("input, select");
        let isValid = true;

        if (step === 2) {
            steps[step].classList.add("completed");
            return true;
        }

        inputs.forEach((input) => {
            const value = input.value.trim();

            // Проверка для текстовых полей, email и чисел
            if (input.required && !value) {
                isValid = false;
                input.classList.add("error");
            } else if (input.type === "email" && input.required) {
                const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
                if (!emailRegex.test(value)) {
                    isValid = false;
                    input.classList.add("error");
                } else {
                    input.classList.remove("error");
                }
            } else if (input.type === "number" && input.required) {
                if (isNaN(value) || value <= 0) {
                    isValid = false;
                    input.classList.add("error");
                } else {
                    input.classList.remove("error");
                }
            } else if (input.type === "radio") {
                // Проверка для группы радио-кнопок
                const radioGroup = document.querySelectorAll(
                    `input[name="${input.name}"]`
                );
                const isChecked = Array.from(radioGroup).some((radio) => radio.checked);
                if (!isChecked) {
                    isValid = false;
                    input.closest(".radio-button-group").classList.add("error");
                } else {
                    input.closest(".radio-button-group").classList.remove("error");
                }
            } else if (input.type === "checkbox" && input.dataset.group) {
                // Проверка для группы чекбоксов
                const checkboxGroup = document.querySelectorAll(
                    `input[data-group="${input.dataset.group}"]`
                );
                const isChecked = Array.from(checkboxGroup).some(
                    (checkbox) => checkbox.checked
                );
                if (!isChecked) {
                    isValid = false;
                    checkboxGroup.forEach((checkbox) => checkbox.classList.add("error"));
                } else {
                    checkboxGroup.forEach((checkbox) =>
                        checkbox.classList.remove("error")
                    );
                }
            } else {
                input.classList.remove("error");
            }
        });

        if (isValid) {
            steps[step].classList.add("completed");
        } else {
            steps[step].classList.remove("completed");
        }

        return isValid;
    };

    const updateStep = () => {
        // Обновляем классы активных шагов
        steps.forEach((step, index) => {
            step.classList.toggle("active", index === currentStep);
        });

        // Обновляем кнопки
        prevButton.classList.toggle("disabled", currentStep === 0);
        nextButton.style.display =
            currentStep === steps.length - 1 ? "none" : "flex";
        sendButton.style.display =
            currentStep === steps.length - 1 ? "flex" : "none";

        // Перемещаем calcSquare и задаем высоту owl-stage
        moveCalcSquare();

        console.log(currentStep)

        if ( depositBlock && currentStep === 4) {
            depositBlock.style.display = "none";
        } else {
            depositBlock.style.display = "flex";
        }
    };

    document.querySelectorAll('input[name="type"]').forEach((radio) => {
        radio.addEventListener("change", updateVenueType);
    });

    personInput.addEventListener("change", () => {
        updateTotalAmount();
        updateSelectedOptions();
        updateSummary();
    });

    timeInput.addEventListener("change", updateSummary);
    dateInput.addEventListener("change", updateSummary);

    checkboxes.forEach((checkbox) => {
        checkbox.addEventListener("change", () => {
            updateTotalAmount();
            updateSelectedOptions();
        });
    });

    const sendOrder = async () => {
        const data = {
            date: setDateElement.textContent.trim(),
            time: setTimeElement.textContent.trim(),
            persons: setPeopleElement.textContent.trim(),
            venueType: setTypeElement.textContent.trim(),
            options: setOptionsElement.textContent.trim(),
            totalAmount: parseFloat(document.querySelector("#final-price").textContent.replace(/[^\d.,]/g, '').replace(',', '.')),
            name: document.getElementById("name1").value.trim(),
            phone: document.getElementById("phone1").value.trim(),
            email: document.getElementById("email1").value.trim(),
            address: document.getElementById("address1").value.trim(),
            paymentOption: document.getElementById("payment-method").value,
            termsAccepted: document.getElementById("terms").checked,
        };

        if (!data.name || !data.phone || !data.email || !data.termsAccepted) {
            alert("Пожалуйста, заполните все обязательные поля и примите условия.");
            return;
        }
		
		
		// Сохраняем данные в PHP-сессию перед отправкой на оплату
const sessionData = {
    action: 'save_order_data',
    date: data.date,
    time: data.time,
    people: data.persons,
    venue: data.venueType,
    extras: data.options.split(',').map(item => item.trim()),
    name: data.name,
    phone: data.phone,
    email: data.email,
    address: data.address,
    promocode: document.getElementById("promocode")?.value || '',
    amount: data.totalAmount
};

await fetch('/wp-admin/admin-ajax.php', {
    method: 'POST',
    headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
    body: new URLSearchParams(sessionData).toString()
});
		
		
		
		

        const postData = new URLSearchParams();
        postData.append("action", "mypos_create_payment");
        postData.append("amount", data.totalAmount.toFixed(2));
        postData.append("name", data.name);
        postData.append("phone", data.phone);
        postData.append("email", data.email);
        postData.append("address", data.address);
        postData.append("booking_data[date]", data.date);
        postData.append("booking_data[time]", data.time);
        postData.append("booking_data[people]", data.persons);
        postData.append("booking_data[venue]", data.venueType);
        postData.append("booking_data[extras]", data.options);

        fetch("/wp-admin/admin-ajax.php", {
            method: "POST",
            headers: { "Content-Type": "application/x-www-form-urlencoded" },
            body: postData.toString(),
        })
            .then(response => response.json())
            .then(result => {
                if (result.success && result.data && result.data.payment_url && result.data.payment_fields) {
                    const form = document.createElement("form");
                    form.action = result.data.payment_url;
                    form.method = "POST";

                    Object.entries(result.data.payment_fields).forEach(([key, value]) => {
                        const input = document.createElement("input");
                        input.type = "hidden";
                        input.name = key;
                        input.value = value;
                        form.appendChild(input);
                    });

                    document.body.appendChild(form);
                    form.submit();
                } else {
                    // Если success = false или нет data → ошибка
                    const errorMessage = typeof result?.data === 'string'
                        ? result.data
                        : JSON.stringify(result?.data, null, 2);
                    alert("Ошибка оплаты:\n" + errorMessage);
                }
            })
            .catch(error => {
                console.error("Ошибка при отправке формы:", error);
                alert("Не удалось отправить заказ. Пожалуйста, попробуйте позже.");
            });
    };



    nextButton.addEventListener("click", () => {
        if (validateStep(currentStep)) {
            if (currentStep < steps.length - 1) {
                currentStep++;
                updateStep();
            }
        } else {
            alert("Please fill in all required fields correctly.");
        }
    });

    prevButton.addEventListener("click", () => {
        if (currentStep > 0) {
            currentStep--;
            updateStep();
        }
    });

    sendButton.addEventListener("click", sendOrder);

    updateStep();
    updateTotalAmount();
    updateSelectedOptions();
    updateSummary();

    window.addEventListener("resize", () => {
        moveCalcSquare();
    });

    paymentMethodSelect.addEventListener("change", updateTotalAmount);
    personInput.addEventListener("change", updateTotalAmount);
    checkboxes.forEach((checkbox) => {
        checkbox.addEventListener("change", updateTotalAmount);
    });

    updateTotalAmount();
    moveCalcSquare()

    window.addEventListener("resize", moveCalcSquare);
    document.addEventListener("DOMContentLoaded", moveCalcSquare);
    const toggleSubmitButton = () => {
        sendButton.disabled = !termsCheckbox.checked;
    };
    termsCheckbox.addEventListener("change", toggleSubmitButton);
    toggleSubmitButton();
});
