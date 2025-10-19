const scrollTop = document.getElementById('scrollToTop');
const whatsappBtn = document.getElementById('whatsappBtn');
const contactForm = document.getElementById('contactForm')

/* contact form function */
contactForm.addEventListener('submit', function (event) {
    event.preventDefault();

    const formData = new FormData(event.target);
    console.log(formData)
    const data = {};
    formData.forEach((value, key) => {
        data[key] = value;
        console.log(data);
    });


    fetch('_baseUrl', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json'
        },
        body: JSON.stringify(data)
    })
        .then(response => {
            if (response.ok) {
                return response.json();
            }
            throw new Error('Network response was not ok');
        })
        .then(responseData => {
            const successMessage = document.getElementById('successMessage');
            successMessage.classList.remove('d-none');

            setTimeout(() => {
                const phoneNumber = '966508999479';
                const whatsappLink = `https://wa.me/${phoneNumber}`;
                window.open(whatsappLink, '_blank');
            }, 2000);
        })
        .catch(error => {
            console.error('There was a problem with the fetch operation:', error);
        });
});

/* Scroll to top function */
scrollTop.addEventListener('click', () => {
    window.scrollTo({
        top: 0,
        behavior: "smooth"
    })
})

/* redirect to whatsapp function */
whatsappBtn.addEventListener('click', () => {
    const phoneNumber = '966508999479';
    const whatsappLink = `https://wa.me/${phoneNumber}`;
    window.open(whatsappLink, '_blank');
})


