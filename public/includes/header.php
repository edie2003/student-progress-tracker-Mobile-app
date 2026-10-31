<!DOCTYPE html>
<html lang="en" <?php echo (isset($_COOKIE['theme']) && $_COOKIE['theme'] === 'dark') ? 'data-theme="dark"' : ''; ?>>
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Student Progress Tracker - Track attendance, grades, and academic progress for vocational institutions.">
    <meta name="keywords" content="student progress, attendance tracking, grades, vocational education, academic management">
    <meta name="author" content="Student Progress Tracker">
    <meta name="theme-color" content="#6C63FF">
    
    <title>Student Progress Tracker</title>
    
    <!-- Favicon -->
    <link rel="icon" type="image/png" href="assets/images/student-progress-tracker.png">
    
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <!-- Font Awesome 6 -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&family=Poppins:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    
    <!-- Custom CSS -->
    <link rel="stylesheet" href="assets/css/style.css">
    
    <!-- Page-specific CSS -->
    <?php if (isset($pageCSS)): ?>
        <style><?php echo $pageCSS; ?></style>
    <?php endif; ?>
</head>
<body>