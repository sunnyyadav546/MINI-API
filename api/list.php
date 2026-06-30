<?php
// JSON Header set karein
header('Content-Type: application/json');

// Kisi bhi ek theme par data array banayein (e.g., Study Tips)
$tips = [
    "Har 45 minute ke baad 5 minute ka break lein.",
    "Apne dosto ko concepts samjha kar padhein.",
    "Revision ke liye short notes banayein."
];

// Data ko JSON me convert karke return karein
echo json_encode($tips);