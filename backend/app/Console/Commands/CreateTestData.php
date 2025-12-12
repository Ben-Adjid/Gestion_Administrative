<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\User;
use App\Models\Dossier;
use App\Models\Document;
use App\Models\Notification;
use Illuminate\Support\Facades\Storage;

class CreateTestData extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'create:test-data';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Create test data for demonstration';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $this->info('Creating test data...');

        // Create test users
        $admin = User::firstOrCreate(
            ['email' => 'admin@admin.com'],
            [
                'name' => 'Admin User',
                'password' => bcrypt('password'),
                'role' => 'admin',
                'phone' => '+235 123456789',
                'address' => 'N\'Djaména, Tchad'
            ]
        );

        $agent = User::firstOrCreate(
            ['email' => 'agent@example.com'],
            [
                'name' => 'Agent User',
                'password' => bcrypt('password'),
                'role' => 'agent',
                'phone' => '+235 987654321',
                'address' => 'N\'Djaména, Tchad'
            ]
        );

        $citizen = User::firstOrCreate(
            ['email' => 'citizen@example.com'],
            [
                'name' => 'Citizen User',
                'password' => bcrypt('password'),
                'role' => 'citizen',
                'phone' => '+235 555123456',
                'address' => 'N\'Djaména, Tchad'
            ]
        );

        // Create test dossiers
        for ($i = 1; $i <= 10; $i++) {
            $dossier = Dossier::create([
                'reference_number' => 'REF-' . str_pad($i, 6, '0', STR_PAD_LEFT),
                'user_id' => $citizen->id,
                'type' => ['naissance', 'mariage', 'deces', 'autre'][array_rand(['naissance', 'mariage', 'deces', 'autre'])],
                'status' => ['en_attente', 'approuve', 'rejete', 'en_cours'][array_rand(['en_attente', 'approuve', 'rejete', 'en_cours'])],
                'description' => "Description du dossier $i",
                'date_evenement' => now()->subDays(rand(1, 365)),
                'lieu_evenement' => ['N\'Djaména', 'Moundou', 'Sarh', 'Abéché'][array_rand(['N\'Djaména', 'Moundou', 'Sarh', 'Abéché'])],
                'metadata' => json_encode(['created_by' => 'system'])
            ]);

            // Create test notifications
            Notification::create([
                'title' => 'Nouveau dossier créé',
                'message' => "Le dossier {$dossier->reference_number} a été créé",
                'type' => 'info',
                'user_id' => $admin->id,
                'dossier_id' => $dossier->id,
                'is_read' => false,
                'data' => json_encode(['dossier_id' => $dossier->id])
            ]);

            Notification::create([
                'title' => 'Statut du dossier',
                'message' => "Votre dossier {$dossier->reference_number} est {$dossier->status}",
                'type' => $dossier->status === 'approuve' ? 'success' : ($dossier->status === 'rejete' ? 'error' : 'info'),
                'user_id' => $citizen->id,
                'dossier_id' => $dossier->id,
                'is_read' => rand(0, 1),
                'data' => json_encode(['dossier_id' => $dossier->id, 'status' => $dossier->status])
            ]);
        }

        // Create sample documents
        Storage::disk('public')->put('documents/sample.pdf', 'Sample PDF content');
        
        for ($i = 1; $i <= 5; $i++) {
            Document::create([
                'title' => "Document $i",
                'file_path' => 'documents/sample.pdf',
                'file_type' => 'application/pdf',
                'file_size' => 1024,
                'dossier_id' => rand(1, 10),
                'user_id' => $citizen->id,
                'status' => ['en_attente', 'approuve', 'rejete'][array_rand(['en_attente', 'approuve', 'rejete'])],
                'description' => "Description du document $i",
                'metadata' => json_encode(['original_name' => "document_$i.pdf"])
            ]);
        }

        $this->info('Test data created successfully!');
        $this->info('Users: admin@admin.com, agent@example.com, citizen@example.com (password: password)');
        $this->info('Dossiers: 10 created');
        $this->info('Documents: 5 created');
        $this->info('Notifications: 20 created');

        return Command::SUCCESS;
    }
}
