/*document.addEventListener('DOMContentLoaded', () => {
    const sortSelect = document.getElementById('sort'); // Сортировка
    const priceMinInput = document.getElementById('price-min'); // Мин. цена
    const priceMaxInput = document.getElementById('price-max'); // Макс. цена
    const applyPriceFilterButton = document.getElementById('apply-price-filter'); // Кнопка фильтрации по цене
    const timeFilterButtons = document.querySelectorAll('.filter-option'); // Кнопки фильтрации по времени
    const slotsContainer = document.querySelector('.slots'); // Контейнер с рейсами

    let activeTimeFilter = null; // Текущий активный фильтр времени (например, "утро")

    // Фильтр по времени
    timeFilterButtons.forEach(button => {
        button.addEventListener('click', () => {
            activeTimeFilter = button.dataset.range;

            // Обновляем отображение рейсов
            filterSlots();
        });
    });

    // Применение фильтра по цене
    applyPriceFilterButton.addEventListener('click', () => {
        filterSlots();
    });

    // Применение сортировки
    sortSelect.addEventListener('change', () => {
        sortSlots();
    });

    // Фильтрация рейсов
    function filterSlots() {
        const minPrice = parseInt(priceMinInput.value) || 0; // Мин. цена (по умолчанию 0)
        const maxPrice = parseInt(priceMaxInput.value) || Infinity; // Макс. цена (по умолчанию бесконечность)
        const slots = slotsContainer.querySelectorAll('.slot');

        slots.forEach(slot => {
            const price = parseInt(slot.dataset.price); // Цена рейса
            const departureTime = slot.dataset.departure; // Время отправления (например, "08:00")
            const [hours, minutes] = departureTime.split(':').map(Number);
            const departureMinutes = hours * 60 + minutes; // Время отправления в минутах от начала дня

            // Проверяем фильтр времени
            let timeMatch = true;
            if (activeTimeFilter === 'morning') {
                timeMatch = departureMinutes >= 360 && departureMinutes < 720; // Утро (06:00–12:00)
            } else if (activeTimeFilter === 'day') {
                timeMatch = departureMinutes >= 720 && departureMinutes < 1080; // День (12:00–18:00)
            } else if (activeTimeFilter === 'evening') {
                timeMatch = departureMinutes >= 1080 && departureMinutes < 1440; // Вечер (18:00–00:00)
            } else if (activeTimeFilter === 'night') {
                timeMatch = departureMinutes >= 0 && departureMinutes < 360; // Ночь (00:00–06:00)
            }

            // Проверяем фильтр по цене
            const priceMatch = price >= minPrice && price <= maxPrice;

            // Отображаем или скрываем слот в зависимости от условий
            if (timeMatch && priceMatch) {
                slot.style.display = 'block';
            } else {
                slot.style.display = 'none';
            }
        });
    }
    
});

document.addEventListener("DOMContentLoaded", () => {
    const slots = document.querySelectorAll(".slot");

    slots.forEach((slot) => {
        const button = slot.querySelector(".book-button");
        button.addEventListener("click", () => {
            showModal(slot);
        });
    });

    function showModal(slot) {
        // Создаём модальное окно
        const modal = document.createElement("div");
        modal.classList.add("modal");

        const overlay = document.createElement("div");
        overlay.classList.add("modal-overlay");

        const seatsContainer = document.createElement("div");
        seatsContainer.classList.add("seats-container");

         // Кнопка закрытия в виде крестика
         const closeButton = document.createElement("button");
         closeButton.textContent = "×";
         closeButton.classList.add("close");
         closeButton.addEventListener("click", () => {
             modal.remove();
             overlay.remove();
         });
 
         modal.appendChild(closeButton);
 

        // Заглушка на 16 мест
        const seatCount = 16;
        const bookedSeats = [3, 8, 12]; // Пример забронированных мест

        for (let i = 1; i <= seatCount; i++) {
            const seat = document.createElement("div");
            seat.classList.add("seat");
            seat.textContent = i;

            if (bookedSeats.includes(i)) {
                seat.classList.add("booked");
            } else {
                // Логика выбора мест
                seat.addEventListener("click", () => {
                    seat.classList.toggle("selected");
                });
            }

            seatsContainer.appendChild(seat);

            // Добавление прохода после 2-го места в каждом ряду
            if (i % 4 === 2) {
                const emptySpace = document.createElement("div");
                emptySpace.style.gridColumn = "span 1";
                emptySpace.style.background = "transparent";
                seatsContainer.appendChild(emptySpace); // Пропуск между 2 и 3 местом
            }
        }

        modal.appendChild(seatsContainer);

       
        // Кнопка оплаты
        const payButton = document.createElement("button");
        payButton.textContent = "Оплатить";
        payButton.classList.add("book-button");
        payButton.addEventListener("click", () => {
            // Собираем данные рейса
            const selectedSeats = Array.from(
                seatsContainer.querySelectorAll(".seat.selected")
            ).map((seat) => seat.textContent);

            if (selectedSeats.length === 0) {
                alert("Выберите хотя бы одно место.");
                return;
            }

            const routeDetails = {
                departure: slot.dataset.departure,
                arrival: slot.dataset.arrival,
                price: slot.dataset.price,
                seats: selectedSeats,
            };

            // Переход на страницу оплаты с передачей данных
            const queryString = new URLSearchParams(routeDetails).toString();
            window.location.href = `page_pay.html?${queryString}`;
        });

        modal.appendChild(payButton);
        document.body.appendChild(overlay);
        document.body.appendChild(modal);

        // Отображаем модальное окно
        overlay.style.display = "block";
        modal.style.display = "block";
    }
});
*/