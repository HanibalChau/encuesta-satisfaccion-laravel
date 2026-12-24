console.log('JS loaded');

//Funcion que guarda los botones y secciones de la pestaña de datos
const dataTabFunction = (e) => {
    const buttons = document.querySelectorAll('button[data-tab]');
    const sections = document.querySelectorAll('section[data-tab]');

    //3console.log(buttons);
    //3console.log(sections);
    //Recorrer los botones y les quitamos el atributo data-active
    buttons.forEach((button) => {
        button.setAttribute('data-active', 'false');
    });

    //Recorrer las secciones y les quitamos el atributo data-active
    sections.forEach((section) => {
        section.setAttribute('data-active', 'false');
    });

    event.target.setAttribute('data-active', 'true');
    const similarAttribute = event.target.getAttribute('data-tab');
    const section = document.querySelector(
        `section[data-tab="${similarAttribute}"]`,
    );
    //**********************************************section[data-tab]=first-tab*********************** */
    section.setAttribute('data-active', 'true');
    //console.log(section);
    sectionToActivate.setAttribute('data-active', 'true');
};

//1dataTabFunction();
document.addEventListener('click', (event) => {
    //2console.log(event.target);
    if (event.target.matches('button[data-tab]')) {
        dataTabFunction(event);
    }
});



