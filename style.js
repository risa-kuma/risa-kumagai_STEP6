(function () {
    'use strict';

    var form = document.getElementById('contact-form');
    if (!form) {
        return;
    }

    var requiredMessage = '必須項目が未入力です。入力内容をご確認ください。';

    form.addEventListener('submit', function (e) {
        e.preventDefault();

        var nameEl = document.getElementById('name');
        var companyEl = document.getElementById('companyName');
        var emailEl = document.getElementById('email');
        var ageEl = document.getElementById('age');
        var messageEl = document.getElementById('message');

        var name = nameEl ? String(nameEl.value) : '';
        var companyName = companyEl ? String(companyEl.value) : '';
        var email = emailEl ? String(emailEl.value) : '';
        var age = ageEl ? String(ageEl.value) : '';
        var message = messageEl ? String(messageEl.value) : '';

        var anyEmpty =
            name === '' ||
            companyName === '' ||
            email === '' ||
            age === '' ||
            message === '';

        if (anyEmpty) {
            window.alert(requiredMessage);
            return;
        }

        var confirmText =
            '入力内容を確認してください。\n\n' +
            'お名前: ' +
            name +
            '\n会社名: ' +
            companyName +
            '\nメールアドレス: ' +
            email +
            '\n年齢: ' +
            age +
            '\nお問い合わせ内容:\n' +
            message +
            '\n\n送信しますか？';

        if (!window.confirm(confirmText)) {
            return;
        }

        form.submit();
    });
})();

(function () {
    'use strict';

    var colors = ['blue', 'red', 'yellow', 'gray'];
    var index = 0;

    var btn = document.querySelector('footer button');
    var footer = document.querySelector('footer');

    if (!btn || !footer) {
        return;
    }

    btn.addEventListener('click', function () {
        footer.style.backgroundColor = colors[index];
        index = (index + 1) % colors.length;
    });
})();
