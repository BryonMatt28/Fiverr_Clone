CREATE TABLE fiverr_clone_users (
    user_id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(255),
    email VARCHAR(255) UNIQUE NOT NULL,
    password TEXT,
    is_client BOOLEAN,
    is_administrator BOOLEAN DEFAULT FALSE,
    bio_description TEXT,
    display_picture TEXT,
    contact_number VARCHAR(255),
    date_added TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE categories (
    category_id INT AUTO_INCREMENT PRIMARY KEY,
    category_name VARCHAR(255) NOT NULL,
    category_description TEXT,
    is_active BOOLEAN DEFAULT TRUE,
    date_added TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE subcategories (
    subcategory_id INT AUTO_INCREMENT PRIMARY KEY,
    category_id INT,
    subcategory_name VARCHAR(255) NOT NULL,
    subcategory_description TEXT,
    is_active BOOLEAN DEFAULT TRUE,
    date_added TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (category_id) REFERENCES categories(category_id)
);

CREATE TABLE proposals (
    proposal_id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT,
    description TEXT,
    image TEXT,
    min_price INT,
    max_price INT,
    category_id INT,
    subcategory_id INT,
    view_count INT DEFAULT 0,
    date_added TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES fiverr_clone_users(user_id),
    FOREIGN KEY (category_id) REFERENCES categories(category_id),
    FOREIGN KEY (subcategory_id) REFERENCES subcategories(subcategory_id)
);

CREATE TABLE offers (
    offer_id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT,
    description TEXT,
    proposal_id INT,
    date_added TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES fiverr_clone_users(user_id),
    FOREIGN KEY (proposal_id) REFERENCES proposals(proposal_id),
    UNIQUE KEY uniq_user_proposal (user_id, proposal_id)
);

-- Insert sample categories
INSERT INTO categories (category_name, category_description) VALUES
('Technology', 'Software development, programming, and technical services'),
('Design & Creative', 'Graphic design, video editing, and creative services'),
('Digital Marketing', 'SEO, social media, and online marketing services'),
('Writing & Translation', 'Content writing, translation, and copywriting services'),
('Business', 'Business consulting, virtual assistance, and administrative services');

-- Insert sample subcategories
INSERT INTO subcategories (category_id, subcategory_name, subcategory_description) VALUES
-- Technology subcategories
(1, 'Web Development', 'Front-end, back-end, and full-stack web development'),
(1, 'Mobile App Development', 'iOS and Android mobile application development'),
(1, 'Game Development', 'Video game design and development'),
(1, 'DevOps & Cloud', 'Server management, cloud services, and deployment'),
(1, 'Data Science & Analytics', 'Data analysis, machine learning, and AI services'),

-- Design & Creative subcategories
(2, 'Graphic Design', 'Logo design, branding, and visual identity'),
(2, 'Web Design', 'UI/UX design and website mockups'),
(2, 'Video Editing', 'Video production and post-production services'),
(2, '3D Modeling & Animation', '3D design, modeling, and animation services'),
(2, 'Photography', 'Photo editing and photography services'),

-- Digital Marketing subcategories
(3, 'SEO', 'Search engine optimization and keyword research'),
(3, 'Social Media Marketing', 'Social media management and advertising'),
(3, 'Content Marketing', 'Content strategy and creation'),
(3, 'PPC Advertising', 'Pay-per-click and online advertising'),
(3, 'Email Marketing', 'Email campaigns and automation'),

-- Writing & Translation subcategories
(4, 'Content Writing', 'Blog posts, articles, and web content'),
(4, 'Copywriting', 'Sales copy and marketing materials'),
(4, 'Technical Writing', 'Documentation and technical content'),
(4, 'Translation', 'Language translation services'),
(4, 'Proofreading & Editing', 'Text editing and proofreading'),

-- Business subcategories
(5, 'Virtual Assistant', 'Administrative and support services'),
(5, 'Business Consulting', 'Strategy and business development'),
(5, 'Market Research', 'Market analysis and research services'),
(5, 'Financial Services', 'Accounting, bookkeeping, and financial planning'),
(5, 'Project Management', 'Project coordination and management services');