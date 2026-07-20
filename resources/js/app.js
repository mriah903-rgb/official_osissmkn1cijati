
import 'bootstrap';




const menuItems = document.querySelectorAll('.nav-link-custom');
menuItems.forEach(item => {
    item.addEventListener('click', function(e) {

        
        menuItems.forEach(menu => {
            menu.classList.remove('bg-dark', 'text-white');
            menu.classList.add('text-dark');
        });
        
        this.classList.remove('text-dark');
        this.classList.add('bg-dark', 'text-white');
    });
});