// ========================================
// Fix для date input - открытие календаря при клике в любом месте поля
// ========================================

/**
 * Инициализирует обработку date input полей
 * Делает весь input кликабельным для открытия календаря
 */
export function initDateInputs() {
    document.addEventListener('DOMContentLoaded', function () {
        // Находим все date input поля
        const dateInputs = document.querySelectorAll('input[type="date"]');

        dateInputs.forEach(function (input) {
            // Делаем весь input кликабельным
            input.addEventListener('click', function (e) {
                // Если клик не на иконку календаря, открываем календарь программно
                if (!e.target.matches('::-webkit-calendar-picker-indicator')) {
                    // Проверяем, поддерживает ли браузер showPicker()
                    if (input.showPicker && typeof input.showPicker === 'function') {
                        try {
                            input.showPicker();
                        } catch (err) {
                            // Если showPicker не поддерживается, фокусируемся на поле
                            // и кликаем на иконку календаря
                            input.focus();
                            const indicator = input.shadowRoot?.querySelector('::-webkit-calendar-picker-indicator');
                            if (indicator) {
                                indicator.click();
                            }
                        }
                    } else {
                        // Fallback для старых браузеров
                        input.focus();
                    }
                }
            });

            // Также делаем поле focusable
            input.style.cursor = 'pointer';

            // Убираем pointer-events: none если есть
            input.style.pointerEvents = 'auto';
        });
    });
}

