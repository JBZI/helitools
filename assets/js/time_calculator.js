
document.addEventListener('DOMContentLoaded', () => {

    const display = document.getElementById('calculator-display');
    const history = document.getElementById('calculator-history');
    const buttons = document.querySelectorAll('.calculator-btn');

    if (!display || !buttons.length) return;

    let currentInput = '00:00';
    let previousValue = null;
    let operator = null;
    let waitingForOperand = false;

    // Affichage des minutes sous forme HH:MM
    function formatTime(totalMinutes) {
        const sign = totalMinutes < 0 ? '-' : '';
        const absolute = Math.abs(totalMinutes);

        const hours = Math.floor(absolute / 60);
        const minutes = absolute % 60;

        return sign +
            String(hours).padStart(2, '0') +
            ':' +
            String(minutes).padStart(2, '0');
    }

    // Conversion HH:MM vers minutes
    function toMinutes(value) {
        const parts = value.split(':');

        return Number(parts[0]) * 60 + Number(parts[1]);
    }

    // Mise à jour écran
    function updateDisplay() {
        display.textContent = currentInput;
    }

    // Saisie des chiffres
    function inputDigit(digit) {

    if (waitingForOperand || currentInput === '00:00') {
        currentInput = digit;
        waitingForOperand = false;
    } else {
        currentInput =
            currentInput === '0'
                ? digit
                : currentInput + digit;
    }

    updateDisplay();
}

    // Saisie des deux-points
    function inputSeparator() {

        if (waitingForOperand) {
            currentInput = '0';
            waitingForOperand = false;
        }

        if (!currentInput.includes(':')) {
            currentInput += ':';
        }

        updateDisplay();
    }

    // Normalisation d'une saisie en HH:MM
    function normalizeInput(value) {

        let parts = value.split(':');

        let hours = Number(parts[0] || 0);
        let minutes = Number(parts[1] || 0);

        if (!Number.isInteger(hours) ||
            !Number.isInteger(minutes) ||
            minutes > 59 ||
            minutes < 0) {
            throw new Error('Horaire invalide');
        }

        return hours * 60 + minutes;
    }

    // Calcul
    function calculate() {

        if (operator === null || previousValue === null) {
            return;
        }

        const currentValue = normalizeInput(currentInput);

        let result;

        switch (operator) {

            case '+':
                result = previousValue + currentValue;
                break;

            case '-':
                result = previousValue - currentValue;
                break;

            case '*':
                result = previousValue * currentValue;
                break;

            case '/':
                if (currentValue === 0) {
                    currentInput = 'Erreur';
                    updateDisplay();
                    operator = null;
                    previousValue = null;
                    return;
                }

                result = previousValue / currentValue;
                break;
        }

        previousValue = result;
        currentInput = formatTime(Math.round(result));
        operator = null;
        waitingForOperand = true;

        updateDisplay();

        if (history) {
            history.textContent = 'Résultat';
        }
    }

    // Choix d'un opérateur
    function handleOperator(nextOperator) {

        let inputValue;

        try {
            inputValue = normalizeInput(currentInput);
        } catch {
            return;
        }

        if (operator && !waitingForOperand) {
            calculate();
            inputValue = previousValue;
        } else {
            previousValue = inputValue;
        }

        operator = nextOperator;
        waitingForOperand = true;

        if (history) {
            history.textContent =
                formatTime(previousValue) + ' ' + nextOperator;
        }
    }

    // Gestion des boutons
    buttons.forEach(button => {

        button.addEventListener('click', () => {

            const value = button.dataset.value;

            if (/^\d$/.test(value)) {
                inputDigit(value);
            }

            else if (value === ':') {
                inputSeparator();
            }

            else if (['+', '-', '*', '/'].includes(value)) {
                handleOperator(value);
            }

            else if (value === '=') {
                calculate();
            }

            else if (value === 'clear') {
                currentInput = '0';
                previousValue = null;
                operator = null;
                waitingForOperand = false;

                if (history) history.textContent = '';

                updateDisplay();
            }

            else if (value === 'backspace') {
                if (!waitingForOperand) {
                    currentInput =
                        currentInput.slice(0, -1) || '0';

                    updateDisplay();
                }
            }

        });

    });

    updateDisplay();

});
