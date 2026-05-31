# E-Klaim API Client

A PHP client for interacting with the E-Klaim API for BPJS Kesehatan claims. Complete UI with Tailwind CSS for all 26 modules from Web Service 5.10.7.

## Project Structure

```
.
├── .env                   # Environment configuration (API keys, URLs)
├── .env.example          # Template file
├── .gitignore            # Git ignore rules
├── README.md             # This file
├── config/
│   └── config.php        # Configuration loader with loadEnv()
├── docs/
│   ├── Manual Web Service 5.10.7.pdf  # Full technical manual
│   └── Manual Web Service 5.10.7.txt  # Text version of manual
├── helpers/
│   └── encryption_helper.php  # AES-256-CBC encryption/decryption
├── modules/
│   ├── ModuleInterface.php    # Interface with validate() and getRequestData()
│   ├── ModuleFactory.php      # Factory for creating modules
│   ├── NewClaim.php           # Module: new_claim
│   ├── UpdatePatient.php      # Module: update_patient
│   ├── DeletePatient.php      # Module: delete_patient
│   ├── SetClaimData.php       # Module: set_claim_data
│   ├── SetDiagnosa.php        # Module: idrg_diagnosa_set
│   ├── GetDiagnosa.php        # Module: idrg_diagnosa_get
│   ├── SetProcedure.php       # Module: idrg_procedure_set
│   ├── GetProcedure.php       # Module: inacbg_procedure_get
│   ├── ClaimPrint.php         # Module: claim_print
│   ├── GetClaimData.php       # Module: get_claim_data
│   ├── DeleteClaim.php        # Module: delete_claim
│   ├── ClaimFinal.php         # Module: claim_final
│   ├── GenerateClaimNumber.php # Module: generate_claim_number
│   ├── SendClaim.php          # Module: send_claim
│   ├── SendClaimIndividual.php # Module: send_claim_individual
│   ├── GetClaimStatus.php     # Module: get_claim_status
│   ├── GrouperIdrgStage1.php  # Module: grouper_idrg_stage1
│   ├── GrouperIdrgStage2.php  # Module: grouper_idrg_stage2
│   ├── GrouperInacbgStage1.php # Module: grouper_inacbg_stage1
│   ├── GrouperInacbgStage2.php # Module: grouper_inacbg_stage2
│   ├── IdrgGrouperFinal.php   # Module: idrg_grouper_final
│   ├── InacbgGrouperFinal.php # Module: inacbg_grouper_final
│   ├── SearchDiagnosisInagrouper.php # Module: search_diagnosis_inagrouper
│   ├── SearchProceduresInagrouper.php # Module: search_procedures_inagrouper
│   ├── SearchDiagnosis.php    # Module: search_diagnosis
│   └── SearchProcedures.php   # Module: search_procedures
├── public/
│   ├── index.php           # Landing page with module grid
│   ├── catalog.php         # Full catalog with sidebar and form
│   └── assets.php          # Shared CSS, JS, icons, and helper functions
└── screenshoot/
    ├── screenshoot_1.png   # Dashboard view screenshot
    ├── screenshoot_2.png   # Form submission screenshot
    └── screenshoot_3.png   # Response display screenshot
```

## Setup

1. Copy `.env.example` to `.env` and configure your settings:
   ```bash
   cp .env.example .env
   ```

2. Edit `.env` with your credentials:
   - `ENCRYPTION_KEY` - 256-bit hex encryption key
   - `API_URL` - E-Klaim API endpoint

3. Ensure the following PHP extensions are installed:
   - OpenSSL
   - cURL
   - JSON

## Usage

### Web UI

There are two UI pages available:

#### Landing Page (`index.php`)
Access via:
```
http://localhost/catalog_eklaim/public/index.php
```

Features:
- **Module Grid** - All 26 modules displayed in categorized cards
- **Quick Access** - Click any module to go to the catalog page
- **Welcome Message** - Brief introduction to the system

#### Catalog Page (`catalog.php`)
Access via:
```
http://localhost/catalog_eklaim/public/catalog.php
```

Features:
- **Sidebar Navigation** - All 26 modules organized in 8 categories
- **Dynamic Forms** - Fields change based on selected module
- **Response Display** - JSON output with status code badges
- **Required Field Indicators** - Red asterisks for mandatory fields
- **Form Persistence** - Form values are preserved after submission
- **Sticky Navigation** - Navigation bar stays visible when scrolling

### Using Modules Programmatically

```php
require_once 'config/config.php';
require_once 'helpers/encryption_helper.php';
require_once 'modules/ModuleFactory.php';

// Create a module
$module = ModuleFactory::create('new_claim');
$module->setNomorKartu('0000668870001')
       ->setNomorSep('0001R0016120507422')
       ->setNomorRm('123-45-67')
       ->setNamaPasien('NAMA TEST PASIEN')
       ->setTglLahir('1940-01-01 02:00:00')
       ->setGender('2');

// Validate
$validation = $module->validate();
if ($validation !== true) {
    die('Validation errors: ' . implode(', ', $validation));
}

// Get request data
$request = $module->getRequestData();
```

## Available Modules (26 total)

### Patient Management
| Method | Class | Description |
|--------|-------|-------------|
| `new_claim` | NewClaim | Create new claim and register patient |
| `update_patient` | UpdatePatient | Update patient data |
| `delete_patient` | DeletePatient | Delete patient data |

### Claim Data
| Method | Class | Description |
|--------|-------|-------------|
| `set_claim_data` | SetClaimData | Set/update claim data |
| `get_claim_data` | GetClaimData | Get claim details |
| `delete_claim` | DeleteClaim | Delete claim |
| `claim_final` | ClaimFinal | Finalize claim |
| `claim_print` | ClaimPrint | Print claim (PDF output) |

### Claim Submission
| Method | Class | Description |
|--------|-------|-------------|
| `generate_claim_number` | GenerateClaimNumber | Generate new claim number |
| `send_claim` | SendClaim | Send collective claims |
| `send_claim_individual` | SendClaimIndividual | Send individual claim |
| `get_claim_status` | GetClaimStatus | Get claim status |

### Diagnosis & Procedure
| Method | Class | Description |
|--------|-------|-------------|
| `idrg_diagnosa_set` | SetDiagnosa | Set diagnosis codes (ICD-10-IM) |
| `idrg_diagnosa_get` | GetDiagnosa | Get diagnosis codes |
| `idrg_procedure_set` | SetProcedure | Set procedure codes (ICD-9-IM) |
| `inacbg_procedure_get` | GetProcedure | Get procedure codes |

### iDRG Grouper
| Method | Class | Description |
|--------|-------|-------------|
| `grouper_idrg_stage1` | GrouperIdrgStage1 | iDRG grouping stage 1 |
| `grouper_idrg_stage2` | GrouperIdrgStage2 | iDRG grouping stage 2 |
| `idrg_grouper_final` | IdrgGrouperFinal | Finalize iDRG coding |

### INACBG Grouper
| Method | Class | Description |
|--------|-------|-------------|
| `grouper_inacbg_stage1` | GrouperInacbgStage1 | INACBG grouping stage 1 |
| `grouper_inacbg_stage2` | GrouperInacbgStage2 | INACBG grouping stage 2 |
| `inacbg_grouper_final` | InacbgGrouperFinal | Finalize INACBG coding |

### Search
| Method | Class | Description |
|--------|-------|-------------|
| `search_diagnosis_inagrouper` | SearchDiagnosisInagrouper | Search iDRG diagnosis codes |
| `search_procedures_inagrouper` | SearchProceduresInagrouper | Search iDRG procedure codes |
| `search_diagnosis` | SearchDiagnosis | Search INACBG diagnosis codes |
| `search_procedures` | SearchProcedures | Search INACBG procedure codes |

## Demo Screenshots

### Dashboard View
![Screenshot 1](screenshoot/screenshoot_1.png)

### Form Submission
![Screenshot 2](screenshoot/screenshoot_2.png)

### Response Display
![Screenshot 3](screenshoot/screenshoot_3.png)

## Security

- Keep `.env` file secure and never commit it to version control
- The encryption uses AES-256-CBC with HMAC signature verification
- Timing-safe comparison prevents timing attacks

## API Reference

For detailed API documentation, refer to:
- `docs/Manual Web Service 5.10.7.txt` - Web Service 5.10.7 documentation
- `docs/Manual Web Service 5.10.7.pdf` - Full technical manual