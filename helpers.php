<?php
session_start();
function sanitize($s){ return htmlspecialchars(trim($s), ENT_QUOTES, 'UTF-8'); }
function redirectTo($p){ header("Location: $p"); exit(); }
function isLoggedIn(){ return isset($_SESSION["user_id"]); }
function isAdmin(){ return isset($_SESSION["role"]) && $_SESSION["role"]==="admin"; }
?>