console.log('JS loaded');

//Funcion que guarda los botones y secciones de la pestaña de datos
const dataTabFunction = (event) => {
    const buttons = document.querySelectorAll('button[data-tab]');
    const sections = document.querySelectorAll('section[data-tab]');

    //Recorrer botones y secciones para desactivarlos
    buttons.forEach((button) => {
        button.setAttribute('data-active', 'false');
    });
    sections.forEach((section) => {
        section.setAttribute('data-active', 'false');
    });

    //Activar el elemento clicado y hacer coincidir el atributo data-tab con la sección correspondiente
    event.target.setAttribute('data-active', 'true');
    const similarAttribute = event.target.getAttribute('data-tab');
    const sectionToActivate = document.querySelector(
        `section[data-tab="${similarAttribute}"]`,
    );
    
    //Activar la sección correspondiente
    sectionToActivate.setAttribute('data-active', 'true');
    //console.log(sectionToActivate);
};


//Control de eventos para los botones de pestañas
document.addEventListener('click', (event) => {
    //2console.log(event.target);
    if (event.target.matches('button[data-tab]')) {
        dataTabFunction(event);
    }
});


//document.addEventListener('DOMContentLoaded', function () {
document.addEventListener('DOMContentLoaded', () => {
    const modalContent = document.querySelector('.modal-content');
    const statusElement = document.getElementById('modal-content');
    const status = statusElement.dataset.status;
    console.log(status);
    const modal = document.getElementById('modal');
    const btnCerrar = document.getElementById('cerrarModal');

    if (status) {
        modalContent.style.display = 'block';
        modal.showModal();
        btnCerrar.addEventListener('click', () => {
            modal.close();
            modalContent.style.display = 'none';
        });
        modal.addEventListener('click', function (e) {
        if (e.target === modal) {
            modal.close();
            modalContent.style.display = 'none';
        }
        });
    }
});
