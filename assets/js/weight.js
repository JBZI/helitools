document.addEventListener('DOMContentLoaded', () => {

    // DECLARATIONS ///////////////////////////////////////

    const aircraft = document.getElementById("aircraft");
    const aircraftWeight = document.getElementById("aircraftWeight")
    const pobButtons = document.querySelectorAll(".pob-btn");
    const totalDisplay = document.getElementById("total");
    const options = document.querySelectorAll(".option");
    const rangeCarburantInput = document.getElementById('carburant');
    const rangeCarburantOutput = document.getElementById('rangeCarburantValue');
    const rangeFretInput = document.getElementById('fret');
    const rangeFretOutput = document.getElementById('rangeFretValue');
    let pobValue = 180;

    rangeCarburantOutput.textContent = rangeCarburantInput.value + ' litres';;
    rangeFretOutput.textContent = rangeFretInput.value + ' Kg';

    

    // FONCTIONS ///////////////////////////////////////////

    function updateAircraftWeight() {
        aircraftWeight.textContent = aircraft.value;
        updateTotal();
    }

    function updateTotal() {
        let total = 0;
        let withoutFuel = 0;

        total += parseInt(aircraft.value, 10) || 0;

        const pob = pobValue;
        total += pob;

        options.forEach(option => {
            if (option.classList.contains("active")) {
                const weight = parseInt(option.dataset.weight, 10) || 0;
                total += weight;
            }
        });

        const carburant = parseInt(rangeCarburantInput.value, 10) || 0;
        total += carburant * 0.8;

        const fret = parseInt(rangeFretInput.value, 10) || 0;
        total += fret;

        totalDisplay.textContent = total;
        // Gestion des couleurs selon le poids
        if (total < 2800) {
            totalDisplay.style.color = 'green';
        } else if (total <= 2950) {
            totalDisplay.style.color = 'orange';
        } else {
            totalDisplay.style.color = 'red';
        }
    }

    // Mise à jour au chargement
    updateAircraftWeight();
    updateTotal();

    // EVEMENTS ///////////////////////////////////////////////

    // evenement poid aircraft
    aircraft.addEventListener("change", updateAircraftWeight);

    // evenement boutons POB
    pobButtons.forEach(btn => {
        btn.addEventListener("click", function() {

            // gestion visuelle (un seul actif)
            pobButtons.forEach(b => b.classList.remove("active"));
            this.classList.add("active");

            // récupérer valeur
            pobValue = parseInt(this.dataset.value, 10) || 0;

            updateTotal();

        });
    });

    // Événements pour les optionnels
    options.forEach(option => {
        option.addEventListener("click", () => {
            option.classList.toggle("active");
            updateTotal();
         });
    });


    // Événements pour le carburant
    rangeCarburantInput.addEventListener('input', function() {
        rangeCarburantOutput.textContent = this.value + ' litres ';
        updateTotal();
    });

    // Événements pour le fret
    rangeFretInput.addEventListener('input', function() {
        rangeFretOutput.textContent = this.value + ' Kg';;
        updateTotal();
    });

    

});