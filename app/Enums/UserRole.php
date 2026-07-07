<?php

namespace App\Enums;

enum UserRole: string
{
    case Admin = 'admin';
    case Manager = 'manager';
    case Pcm = 'pcm';
    case Maintainer = 'maintainer';

    /**
     * @return list<Permission>
     */
    public function permissions(): array
    {
        return match ($this) {
            self::Admin => Permission::cases(),
            self::Manager => [
                Permission::ViewMaintenanceTeams,
                Permission::ManagePositions,
                Permission::ViewPositions,
                Permission::ManageMaintainers,
                Permission::ViewMaintainers,
                Permission::ManageStandardToolKits,
                Permission::ViewStandardToolKits,
                Permission::ManageToolLists,
                Permission::ManageTools,
                Permission::ManageRequests,
                Permission::ManageDeliveries,
                Permission::ManageIncidents,
                Permission::ViewToolLists,
                Permission::ViewTools,
                Permission::ViewRequests,
                Permission::ViewDeliveries,
                Permission::ViewIncidents,
                Permission::ViewReports,
                Permission::GeneratePdf,
            ],
            self::Pcm => [
                Permission::ViewMaintenanceTeams,
                Permission::ViewMaintainers,
                Permission::ViewPositions,
                Permission::ViewStandardToolKits,
                Permission::ViewToolLists,
                Permission::ViewTools,
                Permission::ViewRequests,
                Permission::ViewDeliveries,
                Permission::ViewIncidents,
                Permission::ViewReports,
                Permission::GeneratePdf,
            ],
            self::Maintainer => [
                Permission::ViewTools,
                Permission::ViewStandardToolKits,
                Permission::ViewOwnToolList,
                Permission::RequestTools,
                Permission::ReportToolIncident,
                Permission::RequestToolListUpdate,
                Permission::ConfirmToolReceipt,
            ],
        };
    }

    public function allows(Permission $permission): bool
    {
        return in_array($permission, $this->permissions(), true);
    }
}
