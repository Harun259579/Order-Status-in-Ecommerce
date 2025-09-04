<?php
require_once __DIR__ . '/../admin/dbConfig.php';
?>

<!DOCTYPE html>
<html>
<head>
	<title>My Product Store</title>

	<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/4.6.2/css/bootstrap.min.css" integrity="sha512-rt/SrQ4UNIaGfDyEXZtNcyWvQeOq0QLygHluFQcSjaGB04IxWhal71tKuzP6K8eYXYB6vJV4pHkXcmFGGQ1/0w==" crossorigin="anonymous" referrerpolicy="no-referrer" />
	<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">


	<link rel="stylesheet" type="text/css" href="asstes/css/style.css">

	<style>
		body
		{
			background: #f7f8fa;
			padding-top: 70px;
		}
		.main-wrap
		{
			display: flex;
		}

		.left-sidebar
		{
			width: 260px;
			min-width: 260px;
			background: #fff;
			border-right: 1px solid #e9ecef;
		}

		.content-area
		{
			flex: 1;
		}

		.cat-item
		{
			display: flex;
			align-items: center;
			margin-bottom: 8px;
		}

		.cat-item input
		{
			margin-right: 8px;
		}
		
		/*Product card */
.product-card {
    transition: all 0.3s ease; /* Smooth animation */
    border: 1px solid #ddd;
    border-radius: 5px;
    overflow: hidden;
}

.product-card:hover {
    box-shadow: 0 4px 15px rgba(0, 0, 0, 0.2); /* Shadow on hover */
    transform: translateY(-5px); /* Slightly lift the card */
    background-color: #f9f9f9; /* Optional: change background */
}

		.card-img-top
		{
			width: 100%;
			height: 180px;
			object-fit: cover;
		}
		.product-card img 
		{
			width: 100%;
			height: 180px;
			object-fit: cover;

		}


		.product-card .p-body
		{
			padding: 12px;
		}

	/*side bar ar css*/
		.sticky-sidebar
		{
			position: sticky;
			top: 20px;
		}
	

	.category-link
	{
    display: block;
    text-decoration: none;
    color: #333;
    }

    .category-link.active 
    {
    font-weight: bold;
    color: #007bff;
    }
.cat-item a 
{
	text-decoration: none;

	
}

/*caurosol image  */
.carousel-item img {
    height: 400px;
    object-fit: cover;
    width: 100%;
}


</style>
</head>
<body>

</body>
</html>