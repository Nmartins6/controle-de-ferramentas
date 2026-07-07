<?php

namespace Database\Seeders;

use App\Enums\EmployeeToolListItemCondition;
use App\Enums\EmployeeToolListStatus;
use App\Enums\ToolDeliveryStatus;
use App\Enums\ToolIncidentStatus;
use App\Enums\ToolIncidentType;
use App\Enums\ToolRequestReason;
use App\Enums\ToolRequestStatus;
use App\Enums\UserRole;
use App\Models\EmployeeProfile;
use App\Models\EmployeeToolList;
use App\Models\EmployeeToolListItem;
use App\Models\MaintenanceTeam;
use App\Models\Position;
use App\Models\StandardToolKit;
use App\Models\StandardToolKitItem;
use App\Models\ToolCategory;
use App\Models\ToolDelivery;
use App\Models\ToolDeliveryItem;
use App\Models\ToolIncident;
use App\Models\ToolRequest;
use App\Models\ToolRequestItem;
use App\Models\ToolType;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class DemoDataSeeder extends Seeder
{
    private const PASSWORD = 'password';

    public function run(): void
    {
        DB::transaction(function (): void {
            $users = $this->seedUsers();
            $positions = $this->seedPositions();
            $teams = $this->seedMaintenanceTeams($users);
            $employees = $this->seedEmployees($users, $positions, $teams);
            $categories = $this->seedToolCategories();
            $toolTypes = $this->seedToolTypes($categories);

            $this->seedStandardToolKits($positions, $toolTypes);

            $listItems = $this->seedEmployeeToolLists($employees, $toolTypes);
            $requests = $this->seedToolRequests($users, $employees, $toolTypes);

            $this->seedToolDeliveries($users, $employees, $toolTypes, $requests);
            $this->seedToolIncidents($users, $employees, $toolTypes, $listItems);
        });
    }

    /**
     * @return array<string, User>
     */
    private function seedUsers(): array
    {
        $users = [
            'admin' => ['Administrador', 'admin@example.com', UserRole::Admin],
            'manager' => ['Marina Gestora', 'manager@example.com', UserRole::Manager],
            'manager_turno_b' => ['Bruno Gestor Turno B', 'manager.turnob@example.com', UserRole::Manager],
            'pcm' => ['Paulo PCM', 'pcm@example.com', UserRole::Pcm],
            'nicolas' => ['Nicolas', 'nicolas@example.com', UserRole::Maintainer],
            'joao' => ['João', 'joao@example.com', UserRole::Maintainer],
            'carlos' => ['Carlos', 'carlos@example.com', UserRole::Maintainer],
        ];

        return collect($users)
            ->mapWithKeys(fn (array $data, string $key): array => [
                $key => User::query()->updateOrCreate(
                    ['email' => $data[1]],
                    [
                        'name' => $data[0],
                        'password' => Hash::make(self::PASSWORD),
                        'role' => $data[2],
                        'active' => true,
                    ],
                ),
            ])
            ->all();
    }

    /**
     * @param  array<string, User>  $users
     * @return array<string, MaintenanceTeam>
     */
    private function seedMaintenanceTeams(array $users): array
    {
        $teams = [
            'geral' => [
                'Equipe Manutenção Geral',
                $users['manager'],
                'Atendimento principal das linhas de produção e apoio ao almoxarifado.',
            ],
            'turno_b' => [
                'Equipe Manutenção Turno B',
                $users['manager_turno_b'],
                'Equipe responsável pelo turno B e cobertura de demandas noturnas.',
            ],
        ];

        return collect($teams)
            ->mapWithKeys(fn (array $data, string $key): array => [
                $key => MaintenanceTeam::query()->updateOrCreate(
                    ['name' => $data[0]],
                    [
                        'manager_user_id' => $data[1]->id,
                        'active' => true,
                        'notes' => $data[2],
                    ],
                ),
            ])
            ->all();
    }

    /**
     * @return array<string, Position>
     */
    private function seedPositions(): array
    {
        $positions = [
            'mecanico' => ['Mecânico', 'Manutenção mecânica de máquinas, redutores e transportadores.'],
            'eletricista' => ['Eletricista', 'Manutenção elétrica industrial, painéis e instrumentação básica.'],
            'eletromecanico' => ['Eletromecânico', 'Atuação integrada em manutenção mecânica e elétrica.'],
        ];

        return collect($positions)
            ->mapWithKeys(fn (array $data, string $key): array => [
                $key => Position::query()->updateOrCreate(
                    ['name' => $data[0]],
                    [
                        'description' => $data[1],
                        'active' => true,
                    ],
                ),
            ])
            ->all();
    }

    /**
     * @param  array<string, User>  $users
     * @param  array<string, Position>  $positions
     * @param  array<string, MaintenanceTeam>  $teams
     * @return array<string, EmployeeProfile>
     */
    private function seedEmployees(array $users, array $positions, array $teams): array
    {
        $employees = [
            'nicolas' => [$users['nicolas'], $positions['eletromecanico'], $teams['geral'], '18D', 'Responsável por manutenção corretiva e preventiva nas linhas de produção.'],
            'joao' => [$users['joao'], $positions['mecanico'], $teams['geral'], '22A', 'Atua em mecânica de turno e apoio a setup de máquinas.'],
            'carlos' => [$users['carlos'], $positions['eletricista'], $teams['turno_b'], '15C', 'Atua em elétrica industrial, sensores e painéis de comando.'],
        ];

        return collect($employees)
            ->mapWithKeys(fn (array $data, string $key): array => [
                $key => EmployeeProfile::query()->updateOrCreate(
                    ['tool_code' => $data[3]],
                    [
                        'user_id' => $data[0]->id,
                        'position_id' => $data[1]->id,
                        'maintenance_team_id' => $data[2]->id,
                        'active' => true,
                        'notes' => $data[4],
                    ],
                ),
            ])
            ->all();
    }

    /**
     * @return array<string, ToolCategory>
     */
    private function seedToolCategories(): array
    {
        $categories = [
            'alicates' => ['Alicates', 'Ferramentas manuais para corte, aperto e fixação.'],
            'chaves' => ['Chaves', 'Chaves manuais para aperto e desmontagem.'],
            'medicao' => ['Medição', 'Instrumentos de medição e diagnóstico.'],
            'eletrica' => ['Elétrica', 'Ferramentas de apoio para serviços elétricos.'],
            'organizacao' => ['Organização', 'Itens para guarda, transporte e organização da caixa.'],
            'epi' => ['EPI', 'Equipamentos de proteção individual.'],
        ];

        return collect($categories)
            ->mapWithKeys(fn (array $data, string $key): array => [
                $key => ToolCategory::query()->updateOrCreate(
                    ['name' => $data[0]],
                    [
                        'description' => $data[1],
                        'active' => true,
                    ],
                ),
            ])
            ->all();
    }

    /**
     * @param  array<string, ToolCategory>  $categories
     * @return array<string, ToolType>
     */
    private function seedToolTypes(array $categories): array
    {
        $toolTypes = [
            'alicate_universal' => [$categories['alicates'], 'Alicate universal 8"', 'Alicate para uso geral em manutenção mecânica e elétrica.'],
            'alicate_corte' => [$categories['alicates'], 'Alicate de corte', 'Alicate para corte de fios, abraçadeiras e pequenos componentes.'],
            'chave_combinada_10' => [$categories['chaves'], 'Chave combinada 10mm', 'Chave combinada para porcas e parafusos de 10mm.'],
            'chave_phillips' => [$categories['chaves'], 'Chave Phillips', 'Chave para parafusos com fenda cruzada.'],
            'multimetro' => [$categories['medicao'], 'Multímetro digital', 'Instrumento para medição elétrica básica.'],
            'lanterna' => [$categories['eletrica'], 'Lanterna recarregável', 'Lanterna para inspeções em áreas de baixa iluminação.'],
            'caixa' => [$categories['organizacao'], 'Caixa de ferramentas', 'Caixa individual para guarda das ferramentas.'],
            'carrinho' => [$categories['organizacao'], 'Carrinho de ferramentas', 'Carrinho para transporte de ferramentas no chão de fábrica.'],
            'luva' => [$categories['epi'], 'Luva de proteção', 'Luva para proteção das mãos durante atividades de manutenção.'],
            'oculos' => [$categories['epi'], 'Óculos de proteção', 'Óculos para proteção contra partículas e respingos.'],
        ];

        return collect($toolTypes)
            ->mapWithKeys(fn (array $data, string $key): array => [
                $key => ToolType::query()->updateOrCreate(
                    [
                        'tool_category_id' => $data[0]->id,
                        'name' => $data[1],
                    ],
                    [
                        'description' => $data[2],
                        'unit' => 'un',
                        'active' => true,
                        'purchase_url' => null,
                        'notes' => null,
                    ],
                ),
            ])
            ->all();
    }

    /**
     * @param  array<string, Position>  $positions
     * @param  array<string, ToolType>  $toolTypes
     */
    private function seedStandardToolKits(array $positions, array $toolTypes): void
    {
        $this->upsertPrimaryKit($positions['mecanico'], 'Lista principal - Mecânico', 'Kit base para manutenção mecânica.', [
            'alicate_universal' => [1, true, 'Uso geral de bancada e campo.'],
            'chave_combinada_10' => [1, true, 'Aperto básico em proteções e suportes.'],
            'chave_phillips' => [1, true, 'Abertura de tampas e pequenos ajustes.'],
            'caixa' => [1, true, 'Identificada fisicamente pelo código do manutentor.'],
            'carrinho' => [1, false, 'Usado em rotas maiores de manutenção.'],
            'luva' => [1, true, 'EPI obrigatório.'],
            'oculos' => [1, true, 'EPI obrigatório.'],
        ], $toolTypes);

        $this->upsertPrimaryKit($positions['eletricista'], 'Lista principal - Eletricista', 'Kit base para manutenção elétrica.', [
            'alicate_universal' => [1, true, 'Uso geral em painéis e sensores.'],
            'alicate_corte' => [1, true, 'Corte de cabos e abraçadeiras.'],
            'chave_phillips' => [1, true, 'Abertura de painéis e bornes.'],
            'multimetro' => [1, true, 'Diagnóstico elétrico.'],
            'lanterna' => [1, true, 'Inspeção de painéis e máquinas.'],
            'luva' => [1, true, 'EPI obrigatório.'],
            'oculos' => [1, true, 'EPI obrigatório.'],
        ], $toolTypes);

        $this->upsertPrimaryKit($positions['eletromecanico'], 'Lista principal - Eletromecânico', 'Kit base combinado para manutenção eletromecânica.', [
            'alicate_universal' => [1, true, 'Uso geral em campo.'],
            'alicate_corte' => [1, true, 'Corte de cabos e abraçadeiras.'],
            'chave_combinada_10' => [1, true, 'Ajustes mecânicos básicos.'],
            'chave_phillips' => [1, true, 'Abertura de painéis e tampas.'],
            'multimetro' => [1, true, 'Diagnóstico elétrico.'],
            'lanterna' => [1, true, 'Inspeções em áreas internas de máquinas.'],
            'caixa' => [1, true, 'Identificada fisicamente pelo código do manutentor.'],
            'luva' => [1, true, 'EPI obrigatório.'],
            'oculos' => [1, true, 'EPI obrigatório.'],
        ], $toolTypes);
    }

    /**
     * @param  array<string, array{0: int, 1: bool, 2: string|null}>  $items
     * @param  array<string, ToolType>  $toolTypes
     */
    private function upsertPrimaryKit(Position $position, string $name, string $description, array $items, array $toolTypes): StandardToolKit
    {
        StandardToolKit::query()
            ->where('position_id', $position->id)
            ->where('name', '!=', $name)
            ->where('active', true)
            ->where('is_primary', true)
            ->update(['is_primary' => false]);

        $kit = StandardToolKit::query()->updateOrCreate(
            [
                'position_id' => $position->id,
                'name' => $name,
            ],
            [
                'description' => $description,
                'active' => true,
                'is_primary' => true,
            ],
        );

        foreach ($items as $toolKey => [$quantity, $required, $notes]) {
            StandardToolKitItem::query()->updateOrCreate(
                [
                    'standard_tool_kit_id' => $kit->id,
                    'tool_type_id' => $toolTypes[$toolKey]->id,
                ],
                [
                    'quantity' => $quantity,
                    'required' => $required,
                    'notes' => $notes,
                ],
            );
        }

        return $kit;
    }

    /**
     * @param  array<string, EmployeeProfile>  $employees
     * @param  array<string, ToolType>  $toolTypes
     * @return array<string, EmployeeToolListItem>
     */
    private function seedEmployeeToolLists(array $employees, array $toolTypes): array
    {
        $now = Carbon::now();

        $nicolasList = $this->upsertEmployeeList(
            $employees['nicolas'],
            EmployeeToolListStatus::Updated,
            $now->copy()->subDays(12),
            $now->copy()->addDays(30),
            'Lista individual criada a partir do kit de eletromecânico.',
        );

        $joaoList = $this->upsertEmployeeList(
            $employees['joao'],
            EmployeeToolListStatus::Outdated,
            $now->copy()->subDays(90),
            $now->copy()->subDay(),
            'Lista marcada para revisão por divergência na conferência trimestral.',
        );

        $carlosList = $this->upsertEmployeeList(
            $employees['carlos'],
            EmployeeToolListStatus::UnderReview,
            $now->copy()->subDays(20),
            $now->copy()->addDays(5),
            'Lista em revisão antes da auditoria interna da manutenção elétrica.',
        );

        return [
            'nicolas_alicate_universal' => $this->upsertEmployeeListItem($nicolasList, $toolTypes['alicate_universal'], 1, EmployeeToolListItemCondition::Good, 'Marcado fisicamente com o código 18D.'),
            'nicolas_alicate_corte' => $this->upsertEmployeeListItem($nicolasList, $toolTypes['alicate_corte'], 1, EmployeeToolListItemCondition::Worn, 'Cabo com desgaste visual, ainda utilizável.'),
            'nicolas_multimetro' => $this->upsertEmployeeListItem($nicolasList, $toolTypes['multimetro'], 1, EmployeeToolListItemCondition::Good, 'Pontas de prova conferidas.'),
            'nicolas_caixa' => $this->upsertEmployeeListItem($nicolasList, $toolTypes['caixa'], 1, EmployeeToolListItemCondition::Good, 'Caixa identificada como 18D.'),
            'joao_chave_combinada' => $this->upsertEmployeeListItem($joaoList, $toolTypes['chave_combinada_10'], 1, EmployeeToolListItemCondition::Good, 'Item conferido em bancada.'),
            'joao_luva' => $this->upsertEmployeeListItem($joaoList, $toolTypes['luva'], 1, EmployeeToolListItemCondition::Damaged, 'Solicitar substituição no próximo giro.'),
            'carlos_multimetro' => $this->upsertEmployeeListItem($carlosList, $toolTypes['multimetro'], 1, EmployeeToolListItemCondition::Good, 'Instrumento calibrado para uso operacional.'),
            'carlos_lanterna' => $this->upsertEmployeeListItem($carlosList, $toolTypes['lanterna'], 1, EmployeeToolListItemCondition::Missing, 'Em análise durante revisão da lista.'),
        ];
    }

    private function upsertEmployeeList(
        EmployeeProfile $employee,
        EmployeeToolListStatus $status,
        ?Carbon $lastReviewedAt,
        ?Carbon $reviewDueAt,
        string $notes,
    ): EmployeeToolList {
        return EmployeeToolList::query()->updateOrCreate(
            [
                'employee_profile_id' => $employee->id,
                'active' => true,
            ],
            [
                'status' => $status->value,
                'last_reviewed_at' => $lastReviewedAt,
                'review_due_at' => $reviewDueAt,
                'notes' => $notes,
            ],
        );
    }

    private function upsertEmployeeListItem(
        EmployeeToolList $list,
        ToolType $toolType,
        int $quantity,
        EmployeeToolListItemCondition $condition,
        ?string $notes,
    ): EmployeeToolListItem {
        return EmployeeToolListItem::query()->updateOrCreate(
            [
                'employee_tool_list_id' => $list->id,
                'tool_type_id' => $toolType->id,
            ],
            [
                'quantity' => $quantity,
                'condition' => $condition->value,
                'notes' => $notes,
            ],
        );
    }

    /**
     * @param  array<string, User>  $users
     * @param  array<string, EmployeeProfile>  $employees
     * @param  array<string, ToolType>  $toolTypes
     * @return array<string, ToolRequest>
     */
    private function seedToolRequests(array $users, array $employees, array $toolTypes): array
    {
        $pendingRequest = ToolRequest::query()->updateOrCreate(
            [
                'employee_profile_id' => $employees['nicolas']->id,
                'reason' => ToolRequestReason::Replacement->value,
                'notes' => 'Reposição de lanterna recarregável para atendimento noturno.',
            ],
            [
                'requested_by_user_id' => $users['nicolas']->id,
                'status' => ToolRequestStatus::Pending->value,
                'reviewed_by_user_id' => null,
                'reviewed_at' => null,
                'review_notes' => null,
            ],
        );

        ToolRequestItem::query()->updateOrCreate(
            [
                'tool_request_id' => $pendingRequest->id,
                'tool_type_id' => $toolTypes['lanterna']->id,
            ],
            [
                'quantity' => 1,
                'notes' => 'Lanterna atual com bateria comprometida.',
            ],
        );

        $approvedRequest = ToolRequest::query()->updateOrCreate(
            [
                'employee_profile_id' => $employees['joao']->id,
                'reason' => ToolRequestReason::NewTool->value,
                'notes' => 'Complemento aprovado para a caixa mecânica do turno B.',
            ],
            [
                'requested_by_user_id' => $users['manager']->id,
                'status' => ToolRequestStatus::Approved->value,
                'reviewed_by_user_id' => $users['manager']->id,
                'reviewed_at' => Carbon::now()->subDay(),
                'review_notes' => 'Aprovado para entrega parcial inicial.',
            ],
        );

        ToolRequestItem::query()->updateOrCreate(
            [
                'tool_request_id' => $approvedRequest->id,
                'tool_type_id' => $toolTypes['chave_phillips']->id,
            ],
            [
                'quantity' => 2,
                'notes' => 'Reposição de chaves de uso frequente.',
            ],
        );

        return [
            'pending' => $pendingRequest,
            'approved_for_delivery' => $approvedRequest,
        ];
    }

    /**
     * @param  array<string, User>  $users
     * @param  array<string, EmployeeProfile>  $employees
     * @param  array<string, ToolType>  $toolTypes
     * @param  array<string, ToolRequest>  $requests
     */
    private function seedToolDeliveries(array $users, array $employees, array $toolTypes, array $requests): void
    {
        $delivery = ToolDelivery::query()->updateOrCreate(
            [
                'tool_request_id' => $requests['approved_for_delivery']->id,
            ],
            [
                'employee_profile_id' => $employees['joao']->id,
                'delivered_by_user_id' => $users['manager']->id,
                'status' => ToolDeliveryStatus::PendingConfirmation->value,
                'delivered_at' => Carbon::now()->subHours(4),
                'confirmed_by_user_id' => null,
                'confirmed_at' => null,
                'refused_by_user_id' => null,
                'refused_at' => null,
                'refusal_reason' => null,
                'notes' => 'Entrega parcial aguardando confirmação do João.',
            ],
        );

        ToolDeliveryItem::query()->updateOrCreate(
            [
                'tool_delivery_id' => $delivery->id,
                'tool_type_id' => $toolTypes['chave_phillips']->id,
            ],
            [
                'quantity' => 1,
                'notes' => 'Entrega parcial da requisição aprovada.',
            ],
        );
    }

    /**
     * @param  array<string, User>  $users
     * @param  array<string, EmployeeProfile>  $employees
     * @param  array<string, ToolType>  $toolTypes
     * @param  array<string, EmployeeToolListItem>  $listItems
     */
    private function seedToolIncidents(array $users, array $employees, array $toolTypes, array $listItems): void
    {
        ToolIncident::query()->updateOrCreate(
            [
                'employee_profile_id' => $employees['nicolas']->id,
                'employee_tool_list_item_id' => $listItems['nicolas_alicate_corte']->id,
                'type' => ToolIncidentType::Worn->value,
                'status' => ToolIncidentStatus::Open->value,
            ],
            [
                'reported_by_user_id' => $users['nicolas']->id,
                'tool_type_id' => $toolTypes['alicate_corte']->id,
                'description' => 'Cabo do alicate de corte com desgaste. Manutentor solicita avaliação para substituição.',
                'resolution_notes' => null,
                'resolved_by_user_id' => null,
                'resolved_at' => null,
                'cancelled_at' => null,
            ],
        );
    }
}
