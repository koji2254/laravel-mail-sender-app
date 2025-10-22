import axios from 'axios';
import './bootstrap';

const sendEmailButton = document.getElementById('send_email_button');
const recipientEmailInput = document.getElementById('recipient_email');
const emailMessageInput = document.getElementById('email_message');

const spinner = document.querySelector(".spinner");

sendEmailButton.addEventListener('click', async (e) => {

    e.preventDefault();

    const recipientEmail = recipientEmailInput.value;
    const emailMessage = emailMessageInput.value;

    if (!recipientEmail || !emailMessage) {
        alert('Please fill in both the recipient email and message fields.');
        return;
    }

    spinner.classList.remove("hidden");

    try {
        const response = await axios.post('/api/send-email-api', {
            recipient_email: recipientEmail,
            email_message: emailMessage
        });
        // alert(response.data.message);
        console.log(response.data);
        alert('Email sent successfully!');

    } catch (error) {
        console.error('Error:', error);
        alert('An error occurred while sending the email.');
    }
    finally {
        recipientEmailInput.value = '';
        emailMessageInput.value = '';

        spinner.classList.add("hidden");
    }

});

// Example of using axios if needed
// axios.post('/send-email', {
//     recipient_email: recipientEmail,
//     message: emailMessage
// })
// .then(response => {
//     alert(response.data.message);
// })
// .catch(error => {
//     console.error('Error:', error);
//     alert('An error occurred while sending the email.');
// });
