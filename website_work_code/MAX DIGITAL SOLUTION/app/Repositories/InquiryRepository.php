<?php

declare(strict_types=1);

final class InquiryRepository
{
    public function __construct(private PDO $pdo)
    {
    }

    public function create(array $data, string $ipAddress, string $userAgent): int
    {
        $statement = $this->pdo->prepare(
            'INSERT INTO client_inquiries
                (client_name, business_type, required_service, budget_range, requirements, email, source, ip_address, user_agent)
             VALUES
                (:client_name, :business_type, :required_service, :budget_range, :requirements, :email, :source, :ip_address, :user_agent)'
        );
        $statement->execute([
            'client_name' => $data['name'],
            'business_type' => $data['business_type'],
            'required_service' => $data['service'],
            'budget_range' => $data['budget'],
            'requirements' => $data['requirements'],
            'email' => $data['email'],
            'source' => 'chatbot',
            'ip_address' => $ipAddress,
            'user_agent' => substr($userAgent, 0, 500),
        ]);

        return (int) $this->pdo->lastInsertId();
    }

    public function createConversation(int $inquiryId): int
    {
        $statement = $this->pdo->prepare(
            'INSERT INTO chatbot_conversations (inquiry_id, status) VALUES (:inquiry_id, :status)'
        );
        $statement->execute([
            'inquiry_id' => $inquiryId,
            'status' => 'completed',
        ]);

        return (int) $this->pdo->lastInsertId();
    }

    public function addConversationMessages(int $conversationId, array $data): void
    {
        $statement = $this->pdo->prepare(
            'INSERT INTO chatbot_messages (conversation_id, role, message_text)
             VALUES (:conversation_id, :role, :message_text)'
        );
        $messages = [
            ['user', 'Client name: ' . $data['name']],
            ['user', 'Business type: ' . $data['business_type']],
            ['user', 'Required service: ' . $data['service']],
            ['user', 'Budget range: ' . $data['budget']],
            ['user', 'Project requirements: ' . $data['requirements']],
            ['user', 'Email address: ' . $data['email']],
        ];

        foreach ($messages as [$role, $text]) {
            $statement->execute([
                'conversation_id' => $conversationId,
                'role' => $role,
                'message_text' => $text,
            ]);
        }
    }
}
