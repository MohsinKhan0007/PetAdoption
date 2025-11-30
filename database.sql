-- Create the database
-- CREATE DATABASE IF NOT EXISTS pet_adoption;
-- USE pet_adoption;
-- Create pets table
CREATE TABLE IF NOT EXISTS pets (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    type ENUM('dog', 'cat', 'other') NOT NULL,
    breed VARCHAR(100),
    age FLOAT NOT NULL,
    size ENUM('small', 'medium', 'large') NOT NULL,
    gender ENUM('male', 'female') NOT NULL,
    description TEXT NOT NULL,
    image_url VARCHAR(255) NOT NULL,
    personality TEXT,
    availability BOOLEAN DEFAULT TRUE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);
-- Create adoption_requests table
CREATE TABLE IF NOT EXISTS adoption_requests (
    id INT AUTO_INCREMENT PRIMARY KEY,
    pet_id INT NOT NULL,
    full_name VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL,
    phone VARCHAR(20) NOT NULL,
    address TEXT NOT NULL,
    reason TEXT NOT NULL,
    status ENUM('pending', 'approved', 'rejected') DEFAULT 'pending',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (pet_id) REFERENCES pets(id)
);
-- Create donations table
CREATE TABLE IF NOT EXISTS donations (
    id INT AUTO_INCREMENT PRIMARY KEY,
    donor_name VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL,
    amount DECIMAL(10, 2) NOT NULL,
    message TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);
-- Insert sample pets data
INSERT INTO pets (
        name,
        type,
        breed,
        age,
        size,
        gender,
        description,
        image_url,
        personality
    )
VALUES (
        'Max',
        'dog',
        'Labrador Mix',
        2,
        'large',
        'male',
        'Friendly and energetic dog who loves to play fetch and go for long walks.',
        'https://images.unsplash.com/photo-1601979031925-424e637b09b6?ixlib=rb-4.0.3',
        'Playful, energetic, good with kids'
    ),
    (
        'Luna',
        'cat',
        'Domestic Shorthair',
        1,
        'small',
        'female',
        'Sweet and affectionate cat who loves cuddles and playing with toys.',
        'https://images.unsplash.com/photo-1514888286974-6c03e2ca1dba?ixlib=rb-4.0.3',
        'Affectionate, playful, independent'
    ),
    (
        'Rocky',
        'dog',
        'German Shepherd',
        3,
        'large',
        'male',
        'Loyal and protective dog who is great with families and loves to learn new tricks.',
        'https://images.unsplash.com/photo-1583511655857-d19b40a7a54e?ixlib=rb-4.0.3',
        'Loyal, protective, intelligent'
    );