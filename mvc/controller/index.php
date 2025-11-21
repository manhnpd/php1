<?php
//show header
if ( !isset($_GET['page']) ) {
    include './mvc/view/blocks/header.php';
} else {
    $active = $breadcrumb = '';
    $file = './mvc/view/pages/'.$_GET['page'].'.php';
    if (is_file($file)) {
        switch ($_GET['page']) {
            case 'about':
                $active = 'about';
                $breadcrumb = 'About Us';
                break;
            case 'contact':
                $active = 'contact';
                $breadcrumb = 'Contact Us';
                break;
            case 'product':
                $active = 'product';
                $breadcrumb = 'Products List';
                break;
            case 'specials':
                $active = 'product';
                $breadcrumb = 'Specials List';
                break;
            case 'blog':
                $active = 'blog';
                $breadcrumb = 'Blog';
                break;
                            
            default:
                //$active = '';
                break;
        }
    } else {
        //$active = '';;
    }    
    include './mvc/view/blocks/header-detail.php';
}

//show contents
//echo '<h1 class="m-md-5">HELLO CONTENT CONTROLLER</h1>';
include './mvc/model/connectdb.php'; // connect database & query statement

if ( !isset($_GET['page']) ) {
    include './mvc/controller/home.php';
    include './mvc/view/pages/home.php';
} else {
    $file = './mvc/view/pages/'.$_GET['page'].'.php';
    if (is_file($file)) {
        switch ($_GET['page']) {
            case 'about':
                include './mvc/controller/about.php';
                break;
            case 'contact':
                include './mvc/controller/contact.php';
                break;
            case 'blog':
                include './mvc/controller/blog.php';
                break;
            case 'product':
                include './mvc/controller/category.php';
                include './mvc/controller/product.php';
                break;
            case 'specials':
                include './mvc/controller/category.php';
                include './mvc/controller/product.php';
                break;

            default:
                // include './mvc/controller/home.php';
                break;
        }
        include './mvc/view/pages/'.$_GET['page'].'.php';
    } else {
        include './mvc/view/pages/404.php';
    }
}

//show footer
include './mvc/view/blocks/footer.php';
