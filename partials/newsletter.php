<?php

function newsletter_signup(mysqli $conn, array $input, string $token): string {
    $submittedToken = $input['newsletter_token'] ?? null;
    if (!is_string($submittedToken) || !hash_equals($token, $submittedToken)) {
        return 'Please refresh this page and try again.';
    }

    $value = $input['newsletter_email'] ?? null;
    $email = is_string($value) ? trim($value) : '';
    if (strlen($email) > 254 || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        return 'Enter a valid email address.';
    }

    try {
        if (!$conn->query('CREATE TABLE IF NOT EXISTS newsletter_subscribers (
            email VARCHAR(254) CHARACTER SET ascii COLLATE ascii_general_ci PRIMARY KEY,
            subscribed_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP
        ) ENGINE=InnoDB')) {
            throw new RuntimeException('Newsletter table could not be created.');
        }
        $statement = $conn->prepare(
            'INSERT INTO newsletter_subscribers (email) VALUES (?) ON DUPLICATE KEY UPDATE email = email'
        );
        if ($statement && $statement->bind_param('s', $email) && $statement->execute()) {
            return '';
        }
    } catch (Throwable $error) {
        error_log('Garuda Toys could not save a newsletter signup.');
    }
    return 'We could not save your signup. Please try again later.';
}
