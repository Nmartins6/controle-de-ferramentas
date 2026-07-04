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
                Permission::ManagePositions,
                Permission::ViewPositions,
                Permission::ManageMaintainers,
                Permission::ViewMaintainers,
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
                Permission::ViewMaintainers,
                Permission::ViewPositions,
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
