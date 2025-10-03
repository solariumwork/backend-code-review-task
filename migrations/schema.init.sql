CREATE TABLE IF NOT EXISTS products
(
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY COMMENT 'ID товара',
    uuid CHAR(36) NOT NULL COMMENT 'UUID товара',
    category VARCHAR(255) NOT NULL COMMENT 'Категория товара',
    is_active TINYINT(1) DEFAULT 1 NOT NULL COMMENT 'Флаг активности',
    name VARCHAR(255) NOT NULL COMMENT 'Тип услуги',
    description TEXT NULL COMMENT 'Описание товара',
    thumbnail VARCHAR(255) NULL COMMENT 'Ссылка на картинку',
    price DECIMAL(10,2) NOT NULL COMMENT 'Цена',

    UNIQUE INDEX uuid_unique_idx (uuid),
    INDEX is_active_category_idx (is_active, category)
)
    comment 'Товары';
