<?php

namespace App\Enums;

enum Permission: string
{
    case AccessAllRecords = 'records.access-all';
    case ManageManagers = 'users.manage-managers';
    case ManageMaintenanceTeams = 'maintenance-teams.manage';
    case ManagePositions = 'positions.manage';
    case ManageMaintainers = 'maintainers.manage';
    case ManageStandardToolKits = 'standard-tool-kits.manage';
    case ManageToolLists = 'tool-lists.manage';
    case ManageTools = 'tools.manage';
    case ManageRequests = 'requests.manage';
    case ManageDeliveries = 'deliveries.manage';
    case ManageIncidents = 'incidents.manage';
    case ViewMaintainers = 'maintainers.view';
    case ViewMaintenanceTeams = 'maintenance-teams.view';
    case ViewPositions = 'positions.view';
    case ViewStandardToolKits = 'standard-tool-kits.view';
    case ViewToolLists = 'tool-lists.view';
    case ViewTools = 'tools.view';
    case ViewRequests = 'requests.view';
    case ViewDeliveries = 'deliveries.view';
    case ViewIncidents = 'incidents.view';
    case ViewReports = 'reports.view';
    case GeneratePdf = 'pdf.generate';
    case ViewOwnToolList = 'tool-lists.view-own';
    case RequestTools = 'tool-requests.create-own';
    case ReportToolIncident = 'tool-incidents.report-own';
    case RequestToolListUpdate = 'tool-lists.request-update-own';
    case ConfirmToolReceipt = 'deliveries.confirm-own';
}
