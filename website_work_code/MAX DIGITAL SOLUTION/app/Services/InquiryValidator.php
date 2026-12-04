<?php

declare(strict_types=1);

final class InquiryValidator
{
    private const ALLOWED_SERVICES = [
        'Website Development',
        'SEO Optimization',
        'Social Media Marketing',
        'Branding and Logo Design',
        'Video Editing',
        'Digital Advertising',
        'Google Business Profile Optimization',
        'Not sure yet',
    ];

    private const ALLOWED_BUDGETS = [
        'Under INR 25,000',
        'INR 25,000-50,000',
        'INR 50,000-1 lakh',
        'INR 1 lakh-3 lakh',
        'Above INR 3 lakh',
        'Not sure yet',
    ];

    /** @return array{valid: bool, errors: array<string, string>, data: array<string, string>} */
    public function validate(array $input): array
    {
        $clean = [];
        foreach (['name', 'business_type', 'service', 'budget', 'requirements', 'email', 'website'] as $key) {
            $clean[$key] = is_string($input[$key] ?? null) ? trim($input[$key]) : '';
        }

        $errors = [];
        if ($clean['website'] !== '') {
            $errors['website'] = 'Submission rejected.';
        }
        if (strlen($clean['name']) < 2 || strlen($clean['name']) > 120) {
            $errors['name'] = 'Enter a name between 2 and 120 characters.';
        }
        if (strlen($clean['business_type']) < 2 || strlen($clean['business_type']) > 160) {
            $errors['business_type'] = 'Enter a business type between 2 and 160 characters.';
        }
        if (!in_array($clean['service'], self::ALLOWED_SERVICES, true)) {
            $errors['service'] = 'Choose a valid service.';
        }
        if (!in_array($clean['budget'], self::ALLOWED_BUDGETS, true)) {
            $errors['budget'] = 'Choose a valid budget range.';
        }
        if (strlen($clean['requirements']) < 10 || strlen($clean['requirements']) > 3000) {
            $errors['requirements'] = 'Describe the project in 10 to 3,000 characters.';
        }
        if (!filter_var($clean['email'], FILTER_VALIDATE_EMAIL) || strlen($clean['email']) > 254) {
            $errors['email'] = 'Enter a valid email address.';
        }

        return [
            'valid' => $errors === [],
            'errors' => $errors,
            'data' => [
                'name' => $clean['name'],
                'business_type' => $clean['business_type'],
                'service' => $clean['service'],
                'budget' => $clean['budget'],
                'requirements' => $clean['requirements'],
                'email' => $clean['email'],
            ],
        ];
    }
}
