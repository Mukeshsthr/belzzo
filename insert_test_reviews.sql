-- Insert Test Review Data
-- Run this SQL if you have NO reviews in the database

-- First, check if you have products and users
SELECT COUNT(*) as product_count FROM tbl_product;
SELECT COUNT(*) as user_count FROM tbl_user;

-- If you have products and users, insert test reviews
-- Replace product_id and user_id with actual IDs from your database

-- Test Review 1 (Pending)
INSERT INTO tbl_product_review (product_id, user_id, order_id, name, email, description, star, status, created_at, updated_at)
VALUES (
    1, -- Replace with actual product_id
    1, -- Replace with actual user_id
    NULL,
    'John Doe',
    'john@example.com',
    'Great product! Really loved the quality and fast delivery. Highly recommended!',
    5,
    0, -- Pending
    NOW(),
    NOW()
);

-- Test Review 2 (Approved)
INSERT INTO tbl_product_review (product_id, user_id, order_id, name, email, description, star, status, created_at, updated_at)
VALUES (
    1, -- Replace with actual product_id
    1, -- Replace with actual user_id
    NULL,
    'Jane Smith',
    'jane@example.com',
    'Good product but delivery was a bit slow. Overall satisfied with the purchase.',
    4,
    1, -- Approved
    NOW(),
    NOW()
);

-- Test Review 3 (Rejected)
INSERT INTO tbl_product_review (product_id, user_id, order_id, name, email, description, star, status, created_at, updated_at)
VALUES (
    1, -- Replace with actual product_id
    1, -- Replace with actual user_id
    NULL,
    'Bob Johnson',
    'bob@example.com',
    'Not satisfied with the product quality. Expected better.',
    2,
    2, -- Rejected
    NOW(),
    NOW()
);

-- Test Review 4 (Pending with different product)
INSERT INTO tbl_product_review (product_id, user_id, order_id, name, email, description, star, status, created_at, updated_at)
VALUES (
    2, -- Replace with actual product_id
    1, -- Replace with actual user_id
    NULL,
    'Alice Williams',
    'alice@example.com',
    'Amazing product! Exceeded my expectations. Will definitely buy again.',
    5,
    0, -- Pending
    NOW(),
    NOW()
);

-- Test Review 5 (Approved)
INSERT INTO tbl_product_review (product_id, user_id, order_id, name, email, description, star, status, created_at, updated_at)
VALUES (
    2, -- Replace with actual product_id
    1, -- Replace with actual user_id
    NULL,
    'Charlie Brown',
    'charlie@example.com',
    'Decent product for the price. Good value for money.',
    3,
    1, -- Approved
    NOW(),
    NOW()
);

-- Verify the inserts
SELECT 
    review_id,
    product_id,
    name,
    star,
    status,
    CASE 
        WHEN status = 0 THEN 'Pending'
        WHEN status = 1 THEN 'Approved'
        WHEN status = 2 THEN 'Rejected'
    END as status_text,
    created_at
FROM tbl_product_review
ORDER BY created_at DESC;

-- Check counts
SELECT 
    COUNT(*) as total,
    SUM(CASE WHEN status = 0 THEN 1 ELSE 0 END) as pending,
    SUM(CASE WHEN status = 1 THEN 1 ELSE 0 END) as approved,
    SUM(CASE WHEN status = 2 THEN 1 ELSE 0 END) as rejected
FROM tbl_product_review;
