<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Fast CI4 Page</title>
    <!-- Inline Critical CSS -->
    <style>
        body { font-family: sans-serif; margin: 0; padding: 20px; display: flex; flex-direction: column; align-items: center; }
        .hero { width: 100%; max-width: 800px; text-align: center; }
        img { max-width: 100%; height: auto; }
    </style>
</head>
<body>
    <div class="hero">
        <h1>Welcome to High-Performance CI4</h1>
        <!-- LCP Image: Use fetchpriority="high" and preload 
        <img src="<?= base_url('images/hero.webp'); ?>" 
             alt="Hero Scene" 
             width="800" 
             height="400" 
             fetchpriority="high">
        -->
        <p>This image is the LCP element and loads instantly.</p>
    </div>
</body>
</html>
