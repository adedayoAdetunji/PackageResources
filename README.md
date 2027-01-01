# MdPackageResourceType

Manages shared package resource types (`tb_pkg_resource_type`) and controls whether each resource type is enabled for **Modules**, **Themes**, and **Plugins**.

## Database Schema (`tb_pkg_resource_type`)
| Column | Type | Notes |
|---|---|---|
| `lt_id` | `bigint(16)` | Primary key |
| `resource_type` | `varchar(100)` | Display name (e.g. `Models`, `Controllers`, `Views`) |
| `description` | `varchar(255)` | Optional note |
| `is_enabled` | `tinyint(1)` | Global active flag (`1` / `0`) |
| `module` | `tinyint(1)` | Available for Modules (`1` / `0`) |
| `theme` | `tinyint(1)` | Available for Themes (`1` / `0`) |
| `plugin` | `tinyint(1)` | Available for Plugins (`1` / `0`) |
| `created_at` | `datetime` | Creation timestamp |
| `updated_at` | `datetime` | Last update timestamp |

## API Endpoints
Registered in `Services/MdPackageResourceTypeRoutes.php`:

| Method | Route | Handler | Purpose |
|---|---|---|---|
| `GET` | `/package-resource-types` | `TbPkgResourceTypeController@index` | List resource types (supports `search`, `isEnabled`) |
| `POST` | `/package-resource-types` | `TbPkgResourceTypeController@store` | Create a resource type |
| `PATCH` | `/package-resource-types/{ltId}` | `TbPkgResourceTypeController@update` | Update name, description, and flags |
| `PATCH` | `/package-resource-types/{ltId}/toggle` | `TbPkgResourceTypeController@toggle` | Flip a single flag (`module`, `theme`, `plugin`, or `isEnabled`) |
| `DELETE` | `/package-resource-types/{ltId}` | `TbPkgResourceTypeController@destroy` | Delete a resource type |

## View
Publish `Views/ManageResourceTypes.html` to a LifePage in LifeTechOCMS Admin. It provides:
- Summary metric cards (Total, Enabled, Modules, Themes, Plugins)
- Search, status, and package-scope filters
- One-click **✓ / —** toggle matrix for **Module**, **Theme**, **Plugin**, and global **Status** switch
- Create / Edit modal and SweetAlert2 delete confirmation
- Full Light & Dark mode support
