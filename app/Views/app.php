<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="icon" href="/favicon.svg?v=2" type="image/svg+xml">
    <link rel="icon" href="/favicon.ico?v=2" sizes="16x16 32x32 48x48">
    <link rel="apple-touch-icon" href="/apple-touch-icon.png?v=2">
    <meta name="theme-color" content="#0a0a0a">
    <title><?= isset($page) && is_array($page) && isset($page['props']) && isset($page['props']['title']) ? $page['props']['title'] : 'Portfolio' ?></title>
    <?php 
        $buildPath = FCPATH . 'build/manifest.json';
        if (! file_exists($buildPath)) {
            $alt = FCPATH . 'build/.vite/manifest.json';
            if (file_exists($alt)) {
                $buildPath = $alt;
            }
        }
        if (file_exists($buildPath)):
            $manifest = json_decode(file_get_contents($buildPath), true);
            if (isset($manifest['src/app.js']['css'])): 
                foreach ($manifest['src/app.js']['css'] as $css): 
    ?>
                    <link rel="stylesheet" href="/build/<?= $css ?>">
    <?php 
                endforeach; 
            endif; 
        endif; 
    ?>
</head>
<body>
    <div id="app" data-page="<?= isset($page) && is_array($page) ? htmlspecialchars(json_encode($page), ENT_QUOTES, 'UTF-8') : '{}' ?>"></div>
    
    <?php 
        $buildPath = FCPATH . 'build/manifest.json';
        if (! file_exists($buildPath)) {
            $alt = FCPATH . 'build/.vite/manifest.json';
            if (file_exists($alt)) {
                $buildPath = $alt;
            }
        }
        if (file_exists($buildPath)):
            $manifest = json_decode(file_get_contents($buildPath), true);
            if (isset($manifest['src/app.js']['file'])): 
    ?>
                <script type="module" src="/build/<?= $manifest['src/app.js']['file'] ?>"></script>
    <?php 
            endif; 
        else: 
    ?>
                <script type="module" src="http://localhost:5173/@vite/client"></script>
                <script type="module" src="http://localhost:5173/src/app.js"></script>
    <?php 
        endif; 
    ?>
</body>
</html>
