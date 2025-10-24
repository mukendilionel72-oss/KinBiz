<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;

class GenererModeles extends Command
{
    protected $signature = 'make:modeles 
                            {--force : Écraser les modèles existants}
                            {--relations : Générer les relations automatiquement}';
    
    protected $description = 'Générateur de modèles Eloquent depuis la base de données';

    public function handle()
    {
        $this->info('🚀 Générateur de Modèles KinBiz');
        $this->info('================================');
        
        $this->genererModelesDepuisBase();
        
        $this->info('✅ Génération terminée !');
        $this->info('💡 Conseil : Exécutez "php artisan ide-helper:models --write" pour la documentation');
    }
    
    protected function genererModelesDepuisBase()
    {
        // Obtenir le nom de la base de données
        $database = config('database.connections.mysql.database');
        $tables = DB::select("SHOW TABLES");
        
        $this->info("📊 Analyse de la base : {$database}");
        $this->info("📋 " . count($tables) . " tables détectées");
        
        $modelesCrees = 0;
        $modelesExistants = 0;
        
        foreach ($tables as $table) {
            $tableName = $table->{'Tables_in_' . $database};
            
            // Ignorer les tables système Laravel
            if (in_array($tableName, ['migrations', 'password_resets', 'failed_jobs', 'personal_access_tokens'])) {
                continue;
            }
            
            $resultat = $this->creerModele($tableName);
            
            if ($resultat === 'cree') {
                $modelesCrees++;
            } elseif ($resultat === 'existant') {
                $modelesExistants++;
            }
        }
        
        $this->info("\n📊 RÉCAPITULATIF :");
        $this->info("✅ {$modelesCrees} modèles créés");
        $this->info("⏭️  {$modelesExistants} modèles existants (non modifiés)");
    }
    
    protected function creerModele($tableName)
    {
        $nomModele = Str::studly(Str::singular($tableName));
        $chemin = app_path("Models/{$nomModele}.php");
        
        // COMPORTEMENT MODIFIÉ : Ne JAMAIS écraser les modèles existants
        if (File::exists($chemin)) {
            $this->warn("⏭️  {$nomModele} existe déjà - PAS DE MODIFICATION");
            return 'existant'; // Retourner un statut
        }
        
        // Obtenir les informations de la table
        $colonnes = DB::getSchemaBuilder()->getColumnListing($tableName);
        $relations = $this->option('relations') ? $this->detecterRelations($tableName) : [];
        
        // Générer le contenu du modèle
        $contenu = $this->genererContenuModele($nomModele, $tableName, $colonnes, $relations);
        
        // Créer le fichier
        File::ensureDirectoryExists(app_path('Models'));
        File::put($chemin, $contenu);
        
        $this->info("📁 {$nomModele} CRÉÉ - " . count($colonnes) . " colonnes, " . count($relations) . " relations");
        return 'cree'; // Retourner un statut
    }
    
    protected function detecterRelations($tableName)
    {
        $relations = [];
        $colonnes = DB::getSchemaBuilder()->getColumnListing($tableName);
        
        // Détection des relations belongsTo (clés étrangères)
        foreach ($colonnes as $colonne) {
            if (str_ends_with($colonne, '_id')) {
                $tableLiee = str_replace('_id', '', $colonne);
                
                // Vérifier si la table liée existe
                if (DB::getSchemaBuilder()->hasTable($tableLiee)) {
                    $nomModeleLie = Str::studly(Str::singular($tableLiee));
                    
                    $relations[] = [
                        'type' => 'belongsTo',
                        'methode' => Str::camel($tableLiee),
                        'classe' => $nomModeleLie,
                        'cle' => $colonne
                    ];
                }
            }
        }
        
        // Détection des relations hasMany (inverses)
        $toutesTables = DB::select('SHOW TABLES');
        $database = config('database.connections.mysql.database');
        
        foreach ($toutesTables as $table) {
            $autreTable = $table->{'Tables_in_' . $database};
            
            if ($autreTable !== $tableName) {
                $colonnesAutreTable = DB::getSchemaBuilder()->getColumnListing($autreTable);
                
                foreach ($colonnesAutreTable as $colonne) {
                    // Si l'autre table a une clé étrangère vers cette table
                    if ($colonne === Str::singular($tableName) . '_id') {
                        $nomModeleLie = Str::studly(Str::singular($autreTable));
                        
                        $relations[] = [
                            'type' => 'hasMany',
                            'methode' => Str::camel(Str::plural($autreTable)),
                            'classe' => $nomModeleLie,
                            'cle' => $colonne
                        ];
                    }
                }
            }
        }
        
        return $relations;
    }
    
    protected function genererContenuModele($nomModele, $tableName, $colonnes, $relations)
    {
        // Colonnes remplissables (exclure id, timestamps)
        $colonnesRemplissables = array_filter($colonnes, function($colonne) {
            return !in_array($colonne, ['id', 'created_at', 'updated_at']);
        });
        
        $fillable = "        '" . implode("',\n        '", $colonnesRemplissables) . "'";
        
        // Générer le code des relations
        $codeRelations = '';
        foreach ($relations as $relation) {
            $codeRelations .= "\n    public function {$relation['methode']}()\n    {\n";
            
            if ($relation['type'] === 'belongsTo') {
                $codeRelations .= "        return \$this->belongsTo({$relation['classe']}::class, '{$relation['cle']}');\n    }";
            } elseif ($relation['type'] === 'hasMany') {
                $codeRelations .= "        return \$this->hasMany({$relation['classe']}::class, '{$relation['cle']}');\n    }";
            }
        }
        
        // Template du modèle
        return <<<PHP
<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class {$nomModele} extends Model
{
    protected \$table = '{$tableName}';
    
    protected \$fillable = [
{$fillable}
    ];{$codeRelations}
}
PHP;
    }
}