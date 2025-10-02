document.addEventListener('DOMContentLoaded', function() {
    const header = document.querySelector('header');
    function fixedNavbar() {
        if(header) {
            header.classList.toggle('scroll', window.pageYOffset > 0);
        }
    }
    fixedNavbar();
    window.addEventListener('scroll', fixedNavbar);

    let menu = document.querySelector('#menu-btn');
    let userbtn = document.querySelector('#user-btn');

    if (menu) {
        menu.addEventListener('click', function(){
            let nav = document.querySelector('.navbar');
            if(nav) {
                nav.classList.toggle('active');
            }
        });
    }

    if (userbtn) {
        userbtn.addEventListener('click', function(){
            let userBox = document.querySelector('.user-box')
            if(userBox) {
                userBox.classList.toggle('active')
            }
        });
    }

    /*---------------------------------home page slider-----------------------------------------------*/
    "use strict";
    const leftArrow = document.querySelector('.left-arrow');
    const rightArrow = document.querySelector('.right-arrow');
    const slider = document.querySelector('.slider');

    if(slider) {
        /*------------------------scroll to right------------------------ */
        function scrollRight() {
            if (slider.scrollWidth - slider.clientWidth === slider.scrollLeft) {
                slider.scrollTo({
                    left: 0,
                    behavior: 'smooth'
                });
            } else {
                slider.scrollBy({
                    left: window.innerWidth,
                    behavior: 'smooth'
                });
            }	
        }
        /*------------------------scroll to left------------------------ */
        function scrollLeft() {
            slider.scrollBy({
                left: -window.innerWidth,
                behavior: 'smooth'
            });
        }
        let timerId = setInterval(scrollRight, 7000);
        /*----------------------------reset timer to scroll right------------------------------*/
        function resetTimer(){
            clearInterval(timerId);
            timerId = setInterval(scrollRight, 7000);
        }
        /*----------------------------scroll event------------------------------*/
        slider.addEventListener('click', function(ev){
            if (ev.target === leftArrow || leftArrow.contains(ev.target)) {
                scrollLeft();
                resetTimer();
            }
            if (ev.target === rightArrow || rightArrow.contains(ev.target)) {
                scrollRight();
                resetTimer();
            }
        });
    }
});

// Admin Orders Modal Functions
function viewOrderDetails(orderId) {
    fetch('view_order.php?get_id=' + orderId + '&ajax=1')
        .then(response => response.text())
        .then(data => {
            document.getElementById('orderDetails').innerHTML = data;
            document.getElementById('orderModal').style.display = 'block';
        })
        .catch(error => console.error('Error loading order details:', error));
}

function closeOrderModal() {
    document.getElementById('orderModal').style.display = 'none';
}
