<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <?php 
      // Define page slug (without )
      $pageSlug = basename($_SERVER['PHP_SELF'], '.php');

      // Default site name
      $siteName = "Wimtech";

      // Define dynamic titles & descriptions per page for SEO (customize as needed)
        $seoData = [
            "index" => [
                "title" => "Home - $siteName",
                "description" => "Wimtech is your go-to tech hub for digital training, innovation, and immigration support."
            ],
            "about" => [
                "title" => "About Us - $siteName",
                "description" => "Learn more about Wimtech’s mission to empower tech talents and connect innovators worldwide."
            ],
            "services" => [
                "title" => "Our Services - $siteName",
                "description" => "Explore our digital training, IT solutions, and global opportunities designed to help you succeed."
            ],
            "contact" => [
                "title" => "Contact Us - $siteName",
                "description" => "Get in touch with Wimtech for tech solutions, training, and immigration support."
            ]
        ];

      // Use page-specific SEO data if available, else fallback to generic
      $pageTitle = isset($seoData[$pageSlug]) ? $seoData[$pageSlug]['title'] : ucfirst($pageSlug) . " - $siteName";
      $pageDescription = isset($seoData[$pageSlug]) ? $seoData[$pageSlug]['description'] : "Wimtech offers digital tech training and immigration support to help you succeed abroad.";

      // Build canonical URL dynamically
      $canonicalUrl = "https://" . $_SERVER['HTTP_HOST'] . $_SERVER['REQUEST_URI'];
    ?>

    <title><?php echo htmlspecialchars($pageTitle); ?></title>

    <meta name="description" content="<?php echo htmlspecialchars($pageDescription); ?>">
    <meta name="keywords" content="wise migiration global services, digital training, tech skills, immigration services, canada immigration, job abroad, express entry, skilled workers, tech career, permanent residency, immigration help,">
    <meta name="robots" content="index, follow">

    <!-- Canonical URL -->
    <link rel="canonical" href="<?php echo htmlspecialchars($canonicalUrl); ?>">

    <!-- Favicon -->
    <link href="img/logo.png" rel="icon" type="image/png">

    <!-- Open Graph / Facebook -->
    <meta property="og:title" content="<?php echo htmlspecialchars($pageTitle); ?>" />
    <meta property="og:description" content="<?php echo htmlspecialchars($pageDescription); ?>" />
    <meta property="og:type" content="website" />
    <meta property="og:url" content="<?php echo htmlspecialchars($canonicalUrl); ?>" />
    <meta property="og:image" content="https://<?php echo $_SERVER['HTTP_HOST']; ?>/img/wisemigration_logo.png" />

    <!-- Twitter Card -->
    <meta name="twitter:card" content="summary_large_image" />
    <meta name="twitter:title" content="<?php echo htmlspecialchars($pageTitle); ?>" />
    <meta name="twitter:description" content="<?php echo htmlspecialchars($pageDescription); ?>" />
    <meta name="twitter:image" content="https://<?php echo $_SERVER['HTTP_HOST']; ?>/img/wisemigration_logo.png" />

    <link rel="icon" href="favicon.ico">
    
    <!-- SweetAlert -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11.1.2/dist/sweetalert2.min.css" />
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css">

    <?php 
      $currentPage = basename($_SERVER['PHP_SELF']);
      $bootstrapPages = ['visa.php', 'consultation.php', 'digital-products.php', 'build.php'];

      if (in_array($currentPage, $bootstrapPages)) : ?>
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
        <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
    <?php endif; ?>



    <link href="style.css" rel="stylesheet">
    
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11.1.2/dist/sweetalert2.min.js"></script>


    <!-- Structured Data: Organization -->
    <script type="application/ld+json">
    {
      "@context": "https://schema.org",
      "@type": "Organization",
      "name": "Wimtech",
      "url": "https://<?php echo $_SERVER['HTTP_HOST']; ?>",
      "logo": "https://<?php echo $_SERVER['HTTP_HOST']; ?>/img/wisemigration_logo.png",
      "sameAs": [
        "https://www.facebook.com/wimtech",
        "https://twitter.com/wimtech",
        "https://linkedin.com/company/wimtech"
      ]
    }
    </script>
</head>
<body
  x-data="{ page: 'home', 'darkMode': true, 'stickyMenu': false, 'navigationOpen': false, 'scrollTop': false }"
  x-init="darkMode = JSON.parse(localStorage.getItem('darkMode'));
        $watch('darkMode', value => localStorage.setItem('darkMode', JSON.stringify(value)))"
  :class="{'b eh': darkMode === true}"
>
    <?php include "includes/navbar.php"; ?>