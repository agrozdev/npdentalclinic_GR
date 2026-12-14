<?php

// Greek validation messages. Laravel ships only English (lang/en comes from
// the framework), and APP_FALLBACK_LOCALE=el, so without this file Greek
// visitors saw raw keys such as "validation.required" under form fields.
// Covers the rules used by the contact form and the chat API.

return [
    'accepted' => 'Πρέπει να αποδεχτείτε το πεδίο «:attribute».',
    'array' => 'Το πεδίο «:attribute» πρέπει να είναι λίστα.',
    'email' => 'Το πεδίο «:attribute» πρέπει να είναι έγκυρη διεύθυνση email.',
    'in' => 'Η επιλογή στο πεδίο «:attribute» δεν είναι έγκυρη.',
    'max' => [
        'array' => 'Το πεδίο «:attribute» δεν μπορεί να έχει περισσότερα από :max στοιχεία.',
        'numeric' => 'Το πεδίο «:attribute» δεν μπορεί να είναι μεγαλύτερο από :max.',
        'string' => 'Το πεδίο «:attribute» δεν μπορεί να υπερβαίνει τους :max χαρακτήρες.',
    ],
    'min' => [
        'array' => 'Το πεδίο «:attribute» πρέπει να έχει τουλάχιστον :min στοιχεία.',
        'numeric' => 'Το πεδίο «:attribute» πρέπει να είναι τουλάχιστον :min.',
        'string' => 'Το πεδίο «:attribute» πρέπει να έχει τουλάχιστον :min χαρακτήρες.',
    ],
    'required' => 'Το πεδίο «:attribute» είναι υποχρεωτικό.',
    'size' => [
        'string' => 'Το πεδίο «:attribute» πρέπει να έχει :size χαρακτήρες.',
    ],
    'string' => 'Το πεδίο «:attribute» πρέπει να είναι κείμενο.',
    'uuid' => 'Το πεδίο «:attribute» πρέπει να είναι έγκυρο UUID.',

    'custom' => [
        'consent' => [
            'accepted' => 'Για να στείλετε το μήνυμα, πρέπει να συμφωνήσετε με την πολιτική απορρήτου.',
        ],
    ],

    'attributes' => [
        'name' => 'ονοματεπώνυμο',
        'email' => 'email',
        'phone' => 'τηλέφωνο',
        'subject' => 'θέμα',
        'message' => 'μήνυμα',
        'consent' => 'συγκατάθεση',
    ],
];
