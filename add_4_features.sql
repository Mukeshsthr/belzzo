-- Add 4 Feature Rows to tbl_features table
-- Run this SQL in your database if you prefer direct SQL execution

INSERT INTO tbl_features (title, description_line_1, image, display_order, status, created_at, updated_at) VALUES
('Free Delivery', 'Across India with cash on delivery', NULL, 1, 1, NOW(), NOW()),
('Quality Products', 'Premium quality kids fashion and accessories', NULL, 2, 1, NOW(), NOW()),
('Easy Returns', 'Hassle-free returns within 7 days', NULL, 3, 1, NOW(), NOW()),
('Secure Payment', 'Safe and secure payment options', NULL, 4, 1, NOW(), NOW());

-- After running this SQL:
-- 1. Go to Admin Panel → Content Management
-- 2. Upload images for each feature (will be auto-resized to 200x200)
-- 3. Edit titles and descriptions as needed
-- 4. Save changes
