-- Add dual link/code reset support to an existing installation.
ALTER TABLE password_reset_tokens
    ADD COLUMN reset_code_hash CHAR(64) NULL AFTER token_hash,
    ADD COLUMN reset_code_attempts INT NOT NULL DEFAULT 0 AFTER reset_code_hash;
