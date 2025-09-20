<?php  
require_once __DIR__ . '/../classloader.php';

// Check if user is logged in and is administrator
if (!$userObj->isLoggedIn() || !$userObj->isAdministrator()) {
    header("Location: ../client/login.php");
    exit;
}

// Handle logout
if (isset($_GET['logoutUserBtn'])) {
    $userObj->logout();
    // Clear any remaining session data
    session_start();
    session_unset();
    session_destroy();
    header("Location: ../../index.php?logout=1");
}

// Handle category creation
if (isset($_POST['createCategoryBtn'])) {
    $category_name = htmlspecialchars(trim($_POST['category_name']));
    $category_description = htmlspecialchars(trim($_POST['category_description']));
    
    if (!empty($category_name)) {
        if ($categoryObj->createCategory($category_name, $category_description)) {
            $_SESSION['message'] = "Category created successfully!";
            $_SESSION['status'] = '200';
        } else {
            $_SESSION['message'] = "Failed to create category. Please try again.";
            $_SESSION['status'] = '400';
        }
    } else {
        $_SESSION['message'] = "Category name is required.";
        $_SESSION['status'] = '400';
    }
    header("Location: ../categories.php");
}

// Handle category update
if (isset($_POST['updateCategoryBtn'])) {
    $category_id = $_POST['category_id'];
    $category_name = htmlspecialchars(trim($_POST['category_name']));
    $category_description = htmlspecialchars(trim($_POST['category_description']));
    
    if (!empty($category_name)) {
        if ($categoryObj->updateCategory($category_id, $category_name, $category_description)) {
            $_SESSION['message'] = "Category updated successfully!";
            $_SESSION['status'] = '200';
        } else {
            $_SESSION['message'] = "Failed to update category. Please try again.";
            $_SESSION['status'] = '400';
        }
    } else {
        $_SESSION['message'] = "Category name is required.";
        $_SESSION['status'] = '400';
    }
    header("Location: ../categories.php");
}

// Handle category deletion
if (isset($_POST['deleteCategoryBtn'])) {
    $category_id = $_POST['category_id'];
    
    if ($categoryObj->deleteCategory($category_id)) {
        $_SESSION['message'] = "Category deleted successfully!";
        $_SESSION['status'] = '200';
    } else {
        $_SESSION['message'] = "Failed to delete category. Please try again.";
        $_SESSION['status'] = '400';
    }
    header("Location: ../categories.php");
}

// Handle subcategory creation
if (isset($_POST['createSubcategoryBtn'])) {
    $category_id = $_POST['category_id'];
    $subcategory_name = htmlspecialchars(trim($_POST['subcategory_name']));
    $subcategory_description = htmlspecialchars(trim($_POST['subcategory_description']));
    
    if (!empty($subcategory_name) && !empty($category_id)) {
        if ($subcategoryObj->createSubcategory($category_id, $subcategory_name, $subcategory_description)) {
            $_SESSION['message'] = "Subcategory created successfully!";
            $_SESSION['status'] = '200';
        } else {
            $_SESSION['message'] = "Failed to create subcategory. Please try again.";
            $_SESSION['status'] = '400';
        }
    } else {
        $_SESSION['message'] = "Subcategory name and category are required.";
        $_SESSION['status'] = '400';
    }
    header("Location: ../subcategories.php");
}

// Handle subcategory update
if (isset($_POST['updateSubcategoryBtn'])) {
    $subcategory_id = $_POST['subcategory_id'];
    $category_id = $_POST['category_id'];
    $subcategory_name = htmlspecialchars(trim($_POST['subcategory_name']));
    $subcategory_description = htmlspecialchars(trim($_POST['subcategory_description']));
    
    if (!empty($subcategory_name) && !empty($category_id)) {
        if ($subcategoryObj->updateSubcategory($subcategory_id, $category_id, $subcategory_name, $subcategory_description)) {
            $_SESSION['message'] = "Subcategory updated successfully!";
            $_SESSION['status'] = '200';
        } else {
            $_SESSION['message'] = "Failed to update subcategory. Please try again.";
            $_SESSION['status'] = '400';
        }
    } else {
        $_SESSION['message'] = "Subcategory name and category are required.";
        $_SESSION['status'] = '400';
    }
    header("Location: ../subcategories.php");
}

// Handle subcategory deletion
if (isset($_POST['deleteSubcategoryBtn'])) {
    $subcategory_id = $_POST['subcategory_id'];
    
    if ($subcategoryObj->deleteSubcategory($subcategory_id)) {
        $_SESSION['message'] = "Subcategory deleted successfully!";
        $_SESSION['status'] = '200';
    } else {
        $_SESSION['message'] = "Failed to delete subcategory. Please try again.";
        $_SESSION['status'] = '400';
    }
    header("Location: ../subcategories.php");
}
?>
