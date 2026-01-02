<?php

namespace GRH56\Controllers;

class ControllerFront 
{   
    private $object;
    public $errorsContact;

    // connecting to the model and creating an array for errors display.
    public function __construct(){
        $this->object = new \GRH56\Models\FrontManager();
        $this->errorsContact = [
            0 => '',
            1 => '',
            2 => '',
            3 => '',
            4 => '',
            ];
    }
    

    // home is getting lessons ant testimonials information from the database to display on the front page.
    function home() {
        $lessons = $this->object->displayLessons();
        $testimonials = $this->object->displayTestimonials();
       
        require 'app/views/FRONT/home.php';
    }

    function contact(){
        require 'app/views/FRONT/contact.php';
    }

    function about(){
        require 'app/views/FRONT/about.php';
    }

       public function horeca()
    {
        require 'app/views/FRONT/horeca.php';
    }


       public function generalEnglish()
    {
        require 'app/views/FRONT/generalEnglish.php';
    }
        public function businessEnglish()
    {
        require 'app/views/FRONT/businessEnglish.php';
    }
    
    function courses(){
        require 'app/views/FRONT/courses.php';
    }

    function aboutCookies(){
        require 'app/views/FRONT/cookies.php';
    }
    //contact form verification and message sending
public function send() {
$_POST = filter_input_array(INPUT_POST, FILTER_UNSAFE_RAW, FILTER_REQUIRE_ARRAY);

// Then sanitize each field
foreach ($_POST as $key => $value) {
    $_POST[$key] = htmlspecialchars(trim($value));
}
    // Always use this array with keys to avoid undefined offset
    $errorsContact = $this->errorsContact;  

    // Assign variables safely
    $contact_name = $_POST['contact_name'] ?? '';
    $contact_surname = $_POST['contact_surname'] ?? '';
    $contact_email = $_POST['contact_email'] ?? '';
    $contact_subject = $_POST['contact_subject'] ?? '';
    $contact_message = $_POST['contact_message'] ?? '';

    $errors = 0;

    // Validate required fields
    if (empty($contact_name)) { $errorsContact[0] = "Veuillez remplir ce champ !"; $errors++; }
    if (empty($contact_surname)) { $errorsContact[1] = "Veuillez remplir ce champ !"; $errors++; }
    if (empty($contact_email)) { $errorsContact[2] = "Veuillez remplir ce champ !"; $errors++; }
    elseif (!filter_var($contact_email, FILTER_VALIDATE_EMAIL)) { $errorsContact[2] = "L'adresse e-mail n'est pas valide !"; $errors++; }
    if (empty($contact_subject)) { $errorsContact[3] = "Veuillez remplir ce champ !"; $errors++; }
    if (empty($contact_message)) { $errorsContact[4] = "Veuillez remplir ce champ !"; $errors++; }

    // If no errors, send mail
    if ($errors === 0) {
        $to = 'galba.rp@gmail.com';
        $subject = $contact_subject;
        $message = "From: $contact_name $contact_surname\r\n$contact_email\r\n$contact_message";
        $headers = "MIME-Version: 1.0\r\n";
        $headers .= "Content-type: text/HTML; charset=utf-8\r\n";

        $sent = mail($to, $subject, $message, $headers);

        // $this->object->saveMail($contact_name, $contact_surname, $contact_email, $subject, $message);

        if ($sent) {
            $_POST = []; // clear form
            $message = "Merci, votre message a été envoyé !";
        } else {
            require 'app/views/FRONT/error.php';
            return; // stop execution
        }
    }

    // Pass errors to view
    require 'app/views/FRONT/contact.php';
}


}
