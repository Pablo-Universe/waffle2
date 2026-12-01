<?php
require_once __DIR__ . '/functions.php';
?>
<!DOCTYPE html>
<html lang="uk">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Лабораторна робота №7 — AJAX-опитування</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <main class="container">
        <section class="card">
            <p class="badge">ЛАБОРАТОРНА РОБОТА №7 • ЗАВДАННЯ 3 (AJAX)</p>
            <h1>Опитування: штучний інтелект у навчанні</h1>
            <p class="subtitle">Форма надсилається на сервер у фоновому режимі за допомогою <code>XMLHttpRequest</code> без перезавантаження сторінки.</p>

            <div id="ajax-result" class="alert hidden" role="status" aria-live="polite"></div>

            <form id="survey-form" action="submit.php" method="POST">
                <div class="form-group">
                    <label for="name">Ім’я респондента</label>
                    <input type="text" id="name" name="name" placeholder="Введіть ваше ім’я" required>
                </div>

                <div class="form-group">
                    <label for="email">Email респондента</label>
                    <input type="email" id="email" name="email" placeholder="example@gmail.com" required>
                </div>

                <fieldset class="form-group">
                    <legend>1. Як часто ви використовуєте інструменти штучного інтелекту?</legend>
                    <label class="radio-label"><input type="radio" name="frequency" value="Щодня" required> Щодня</label>
                    <label class="radio-label"><input type="radio" name="frequency" value="Кілька разів на тиждень"> Кілька разів на тиждень</label>
                    <label class="radio-label"><input type="radio" name="frequency" value="Рідко"> Рідко</label>
                    <label class="radio-label"><input type="radio" name="frequency" value="Не використовую"> Не використовую</label>
                </fieldset>

                <fieldset class="form-group">
                    <legend>2. Для чого найчастіше застосовуєте ШІ?</legend>
                    <label class="radio-label"><input type="radio" name="purpose" value="Написання та відлагодження коду" required> Написання та відлагодження коду</label>
                    <label class="radio-label"><input type="radio" name="purpose" value="Пояснення складних тем і конспектів"> Пояснення складних тем і конспектів</label>
                    <label class="radio-label"><input type="radio" name="purpose" value="Переклад та редагування текстів"> Переклад та редагування текстів</label>
                </fieldset>

                <div class="form-group">
                    <label for="comment">3. Ваш коментар щодо користі ШІ у навчанні</label>
                    <textarea id="comment" name="comment" rows="3" placeholder="Короткий відгук..."></textarea>
                </div>

                <div class="actions-row">
                    <button type="submit" id="submit-btn" class="btn-primary">Надіслати анкету (AJAX)</button>
                    <a href="jokes.html" class="btn-secondary">Жарти (Завдання 2)</a>
                    <a href="bonus.html" class="btn-secondary">Бонусна таблиця</a>
                </div>
            </form>
        </section>
    </main>

    <script>
        document.getElementById("survey-form").addEventListener("submit", function (event) {
            event.preventDefault();

            const form = this;
            const resultBox = document.getElementById("ajax-result");
            const submitBtn = document.getElementById("submit-btn");
            const formData = new FormData(form);

            submitBtn.disabled = true;
            submitBtn.textContent = "Відправка...";

            const xhttp = new XMLHttpRequest();
            xhttp.onreadystatechange = function () {
                if (this.readyState === 4) {
                    submitBtn.disabled = false;
                    submitBtn.textContent = "Надіслати анкету (AJAX)";
                    resultBox.classList.remove("hidden", "alert-success", "alert-error");

                    if (this.status === 200) {
                        try {
                            const response = JSON.parse(this.responseText);
                            if (response.success) {
                                resultBox.classList.add("alert-success");
                                resultBox.innerHTML =
                                    "<strong>Опитування завершено!</strong><br>" +
                                    "Дякуємо за участь, <b>" + response.name + "</b>!<br>" +
                                    "Ваші відповіді успішно збережено без перезавантаження сторінки.<br>" +
                                    "<span>Дата та час заповнення: <b>" + response.submitted_at + "</b> (за київським часом)</span>";
                                form.reset();
                            } else {
                                resultBox.classList.add("alert-error");
                                resultBox.textContent = response.message || "Помилка валідації даних.";
                            }
                        } catch (e) {
                            resultBox.classList.add("alert-error");
                            resultBox.textContent = "Некоректна відповідь сервера.";
                        }
                    } else {
                        resultBox.classList.add("alert-error");
                        resultBox.textContent = "Помилка з’єднання із сервером (HTTP " + this.status + ").";
                    }
                }
            };

            xhttp.open("POST", "submit.php", true);
            xhttp.setRequestHeader("X-Requested-With", "XMLHttpRequest");
            xhttp.send(formData);
        });
    </script>
</body>
</html>