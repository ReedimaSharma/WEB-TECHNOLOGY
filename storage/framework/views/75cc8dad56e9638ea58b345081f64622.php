
<!DOCTYPE html>
<html>
<head>
    <title>Library Management System</title>
</head>
<body>

    <h1>Library Management System</h1>

    <h2>Available Books</h2>

    <ul>
        <?php $__currentLoopData = $books; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $book): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <li><?php echo e($book); ?></li>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    </ul>

</body>
</html>
<?php /**PATH C:\Users\DHRUV\OneDrive\Laravel_Practical_12\Library_Management_System\resources\views/library.blade.php ENDPATH**/ ?>