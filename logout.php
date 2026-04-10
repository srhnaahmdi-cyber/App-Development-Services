<?php
/*
================================================================================
PROJECT: Internet Application Development Services
ACADEMIC YEAR: 2026
GROUP PROJECT - IT Students

TEAM MEMBERS:
- Raghad Al-Arifi
- Mieaad Al-Hatami
- Banan Al-Hatami
- Arjuana Bajouda
- Afnan Al-Sulami

DESCRIPTION: Logout Handler
This file handles user logout by destroying the session and redirecting to
the homepage. It has been implemented by the team to ensure secure session
termination.
================================================================================
*/

if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

session_destroy();
header('Location: index.php');
exit();
?>
