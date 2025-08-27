<?php
if (!empty($_SESSION['admin'])) {
    header("Location: /admin/dashboard");
} elseif (!empty($_SESSION['student'])) {
    header("Location: /");
}
