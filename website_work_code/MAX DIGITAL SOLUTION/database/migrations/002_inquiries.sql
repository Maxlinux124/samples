CREATE TABLE client_inquiries (
    id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    client_name VARCHAR(120) NOT NULL,
    business_type VARCHAR(160) NOT NULL,
    required_service VARCHAR(160) NOT NULL,
    budget_range VARCHAR(80) NOT NULL,
    requirements TEXT NOT NULL,
    email VARCHAR(254) NOT NULL,
    source VARCHAR(40) NOT NULL DEFAULT 'chatbot',
    status VARCHAR(30) NOT NULL DEFAULT 'new',
    ip_address VARCHAR(45) NULL,
    user_agent VARCHAR(500) NULL,
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    PRIMARY KEY (id),
    KEY idx_client_inquiries_status_created (status, created_at),
    KEY idx_client_inquiries_email (email)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE chatbot_conversations (
    id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    inquiry_id BIGINT UNSIGNED NULL,
    status VARCHAR(30) NOT NULL DEFAULT 'in_progress',
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    PRIMARY KEY (id),
    KEY idx_chatbot_conversations_inquiry (inquiry_id),
    CONSTRAINT fk_chatbot_conversations_inquiry
        FOREIGN KEY (inquiry_id) REFERENCES client_inquiries (id)
        ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE chatbot_messages (
    id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    conversation_id BIGINT UNSIGNED NOT NULL,
    role VARCHAR(20) NOT NULL,
    message_text TEXT NOT NULL,
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (id),
    KEY idx_chatbot_messages_conversation (conversation_id, created_at),
    CONSTRAINT fk_chatbot_messages_conversation
        FOREIGN KEY (conversation_id) REFERENCES chatbot_conversations (id)
        ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
