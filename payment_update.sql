USE hotel_db;

ALTER TABLE bookings
    ADD COLUMN payment_method VARCHAR(30) NOT NULL DEFAULT 'Cash at Hotel',
    ADD COLUMN payment_status VARCHAR(20) NOT NULL DEFAULT 'Pending',
    ADD COLUMN amount DECIMAL(10,2) NOT NULL DEFAULT 0.00,
    ADD COLUMN transaction_id VARCHAR(100) NULL,
    ADD COLUMN payment_date DATETIME NULL;
