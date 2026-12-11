/* Regina Cosmétics : comportements communs (sans dépendance hors Bootstrap) */
(function () {
    'use strict';

    // Confirmation avant envoi des formulaires marqués data-confirm
    // (une fenêtre modale Bootstrap, créée une seule fois).
    let modal, modalMessage, formEnAttente;

    function getModal() {
        if (modal) return modal;
        const el = document.createElement('div');
        el.className = 'modal fade';
        el.tabIndex = -1;
        el.setAttribute('aria-labelledby', 'confirm-titre');
        el.setAttribute('aria-hidden', 'true');
        el.innerHTML =
            '<div class="modal-dialog modal-dialog-centered"><div class="modal-content">' +
            '<div class="modal-header"><h2 class="modal-title h5" id="confirm-titre">Confirmation</h2>' +
            '<button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Fermer"></button></div>' +
            '<div class="modal-body"><p class="mb-0" data-confirm-message></p></div>' +
            '<div class="modal-footer"><button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Annuler</button>' +
            '<button type="button" class="btn btn-danger" data-confirm-ok>Confirmer</button></div>' +
            '</div></div>';
        document.body.appendChild(el);
        modalMessage = el.querySelector('[data-confirm-message]');
        el.querySelector('[data-confirm-ok]').addEventListener('click', function () {
            const form = formEnAttente;
            formEnAttente = null;
            modal.hide();
            if (form) {
                form.dataset.confirmed = '1';
                form.requestSubmit ? form.requestSubmit() : form.submit();
            }
        });
        modal = new bootstrap.Modal(el);
        return modal;
    }

    document.addEventListener('submit', function (event) {
        const form = event.target;
        if (!form.matches('form[data-confirm]') || form.dataset.confirmed === '1') return;
        event.preventDefault();
        formEnAttente = form;
        getModal();
        modalMessage.textContent = form.dataset.confirm;
        modal.show();
    }, true);

    // Validation Bootstrap des formulaires .needs-validation
    document.addEventListener('submit', function (event) {
        const form = event.target;
        if (!form.matches('form.needs-validation')) return;
        if (!form.checkValidity()) {
            event.preventDefault();
            event.stopPropagation();
            const premier = form.querySelector(':invalid');
            if (premier) premier.focus();
        }
        form.classList.add('was-validated');
    });

    // Empêche le double envoi (bouton désactivé après soumission valide)
    document.addEventListener('submit', function (event) {
        if (event.defaultPrevented) return;
        const bouton = event.target.querySelector('button[type="submit"][data-loading-text]');
        if (bouton) {
            setTimeout(function () {
                bouton.disabled = true;
                bouton.textContent = bouton.dataset.loadingText;
            }, 0);
        }
    });
})();
