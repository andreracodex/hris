-- Disable foreign key checks temporarily (optional)
SET FOREIGN_KEY_CHECKS = 0;

-- Insert data into landing_posts (MySQL doesn’t support IDENTITY_INSERT)
INSERT INTO `landing_posts` (`id`, `title`, `slug`, `post`, `post_url`, `images_url`, `created_by`, `updated_by`, `deleted_by`, `created_at`, `updated_at`, `deleted_at`) VALUES
(1, 'Environment friendly paper', 'Processing Company', 'Produces Recycled Paper by using Waste Paper Raw Materials. Capables in producing paper, starting from Brown Paper, White Paper up to Colour Paper in accordance with the customer demand.', NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL),
(2, 'Vission', 'Vission', 'Become a leading paper processing company in quality with a strong competitiviness and environtment friendly', NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL),
(3, 'Mission', 'Mission', 'Performing a continuous optimization in any fields by applying human resources and technology breakthrough', NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL);

-- Re-enable foreign key checks
SET FOREIGN_KEY_CHECKS = 1;
