-- =============================================
-- BELZZO PRODUCT GENDER CONFIGURATION
-- =============================================
-- This file contains SQL queries to properly configure
-- product_live_area field for Boys/Girls/Unisex filtering
--
-- The gender system uses numeric IDs:
-- 1 = Boys
-- 2 = Girls  
-- 3 = Unisex
-- 4 = Accessories
--
-- Products can belong to multiple categories (comma-separated)
-- Example: '1,3' = Available for Boys and Unisex
-- =============================================

-- View current product_live_area values
SELECT product_id, product_nm, product_live_area 
FROM tbl_product 
WHERE status = 1 
ORDER BY product_id;

-- =============================================
-- EXAMPLE UPDATES
-- =============================================

-- Set specific products to Boys only (1)
-- UPDATE tbl_product SET product_live_area = '1' WHERE product_id IN (1, 2, 3);

-- Set specific products to Girls only (2)
-- UPDATE tbl_product SET product_live_area = '2' WHERE product_id IN (4, 5, 6);

-- Set specific products to Unisex only (3)
-- UPDATE tbl_product SET product_live_area = '3' WHERE product_id IN (7, 8, 9);

-- Set products available for Boys AND Girls
-- UPDATE tbl_product SET product_live_area = '1,2' WHERE product_id IN (10, 11);

-- Set products available for All (Boys, Girls, Unisex)
-- UPDATE tbl_product SET product_live_area = '1,2,3' WHERE product_id IN (12, 13);

-- =============================================
-- BULK UPDATE EXAMPLES
-- =============================================

-- Set all Loafers to Boys
-- UPDATE tbl_product SET product_live_area = '1' WHERE product_nm LIKE '%Loafer%';

-- Set all Sneakers to Unisex
-- UPDATE tbl_product SET product_live_area = '3' WHERE product_nm LIKE '%Sneaker%';

-- Set products in certain categories
-- Boys shoes (assuming category_id 1 is boys)
-- UPDATE tbl_product SET product_live_area = '1' WHERE category_id = 1;

-- Girls shoes (assuming category_id 2 is girls)
-- UPDATE tbl_product SET product_live_area = '2' WHERE category_id = 2;

-- Unisex shoes (assuming category_id 3 is unisex)  
-- UPDATE tbl_product SET product_live_area = '3' WHERE category_id = 3;

-- =============================================
-- VERIFY UPDATES
-- =============================================

-- Count products by gender
SELECT 
    '1 (Boys)' as gender,
    COUNT(*) as count 
FROM tbl_product 
WHERE status = 1 
AND (product_live_area = '1' 
     OR product_live_area LIKE '1,%' 
     OR product_live_area LIKE '%,1,%' 
     OR product_live_area LIKE '%,1')
UNION ALL
SELECT 
    '2 (Girls)' as gender,
    COUNT(*) as count 
FROM tbl_product 
WHERE status = 1 
AND (product_live_area = '2' 
     OR product_live_area LIKE '2,%' 
     OR product_live_area LIKE '%,2,%' 
     OR product_live_area LIKE '%,2')
UNION ALL
SELECT 
    '3 (Unisex)' as gender,
    COUNT(*) as count 
FROM tbl_product 
WHERE status = 1 
AND (product_live_area = '3' 
     OR product_live_area LIKE '3,%' 
     OR product_live_area LIKE '%,3,%' 
     OR product_live_area LIKE '%,3');

-- =============================================
-- RECOMMENDED: Set default for products with NULL values
-- =============================================
-- Make all NULL products Unisex by default
-- UPDATE tbl_product SET product_live_area = '3' WHERE product_live_area IS NULL OR product_live_area = '';

-- =============================================
-- COMPLETE EXAMPLE SETUP
-- =============================================
-- Uncomment and modify these queries to set up your products:

-- Products 1-10: Boys
UPDATE tbl_product SET product_live_area = '1' WHERE product_id BETWEEN 1 AND 10 AND status = 1;

-- Products 11-20: Girls  
-- UPDATE tbl_product SET product_live_area = '2' WHERE product_id BETWEEN 11 AND 20 AND status = 1;

-- Products 21-30: Unisex
-- UPDATE tbl_product SET product_live_area = '3' WHERE product_id BETWEEN 21 AND 30 AND status = 1;

-- Set remaining products to show in all categories
-- UPDATE tbl_product SET product_live_area = '1,2,3' WHERE product_live_area IS NULL AND status = 1;
