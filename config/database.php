<?php

function getDatabaseConfig(): array
{
    return [
        "database" => [
            "test" => [
                "url" => $_ENV["PDO_DB_URL"],
                "username" => $_ENV["PDO_DB_USERNAME"],
                "password" => $_ENV["PDO_DB_PASSWORD"]
            ],
            "prod" => [
                "url" => $_ENV["PDO_DB_URL"],
                "username" => $_ENV["PDO_DB_USERNAME"],
                "password" => $_ENV["PDO_DB_PASSWORD"]
            ]
        ]
    ];
}
