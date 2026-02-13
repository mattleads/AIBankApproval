# AI-Powered Loan Approval Workflow

This project is a demonstration of a modern, AI-enhanced loan approval system built with Symfony 7.4. It uses the Symfony Workflow component to manage the application lifecycle and integrates with OpenAI's GPT-4o via the Symfony AI Bundle to perform intelligent, automated risk assessment.

The application exposes a simple REST API to submit loan applications, which are then processed asynchronously.

## Key Features

*   **State Machine Workflow**: Manages the loan application status from `draft` to `approved` or `rejected`.
*   **AI-Powered Scoring**: Leverages an AI agent to analyze applicant data and provide a risk score and reasoning.
*   **Asynchronous Processing**: Uses the Symfony Messenger component to handle AI scoring in the background, ensuring the API remains responsive.
*   **RESTful API**: Simple endpoint for submitting applications.
*   **Configurable Logic**: The thresholds for approving, rejecting, or referring an application for manual review are easily configurable.

## How It Works

1.  A new loan application is submitted via a `POST` request to the `/api/loan/submit` endpoint.
2.  The application is saved with an initial status of `draft`. The workflow component immediately transitions it to `processing_score`.
3.  This transition triggers an event listener (`LoanScoringListener`).
4.  The listener dispatches a `ScoreLoanApplication` message to the message bus.
5.  A message handler (`ScoreLoanApplicationHandler`) picks up the message and invokes the `LoanAutomationService`.
6.  The `LoanAutomationService` calls the `LoanScorer`, which formats the applicant's financial data and sends it to the `risk_officer` AI agent.
7.  The AI agent (powered by GPT-4o) evaluates the data and returns a JSON object containing a risk `score` (0-100) and `reasoning`.
8.  Based on the returned score, the `LoanAutomationService` applies the next transition in the workflow:
    *   **Score >= 80**: `auto_approve` -> `approved`
    *   **Score < 40**: `auto_reject` -> `rejected`
    *   **Otherwise**: `refer_to_underwriter` -> `manual_review`

## Getting Started

### Prerequisites

*   PHP 8.2 or higher
*   [Composer](https://getcomposer.org/)
*   An [OpenAI API key](https://platform.openai.com/api-keys)
*   The [Symfony CLI](https://symfony.com/download) (optional, but recommended)

### Installation & Configuration

1.  **Clone the repository:**
    ```bash
    git clone https://github.com/mattleads/ai_bank_approval.git
    cd ai_bank_approval
    ```

2.  **Install PHP dependencies:**
    ```bash
    composer install
    ```

3.  **Configure your environment:**
    Create a local environment file by copying the example:
    ```bash
    cp .env .env.local
    ```
    Create `.env.local` and add your OpenAI API key:
    ```
    OPENAI_API_KEY=sk-YourSecretKeyHere
    ```
    The application can use any doctrine database.

## Usage

### 1. Run the Application

Start the Symfony development server:
```bash
symfony server:start -d
```
Or, if you don't have the Symfony CLI:
```bash
php -S localhost:8080 -t public
```

### 2. Submit a Loan Application

Use `curl` or any API client to send a `POST` request to the `/api/loan/submit` endpoint. The application's status will be updated asynchronously.

#### Example 1: High-Quality Applicant (Likely to be Auto-Approved)

This applicant has a very low Debt-to-Income (DTI) ratio.

```bash
curl -X POST http://localhost:8080/api/loan/submit 
  -H "Content-Type: application/json" 
  -d '{
    "name": "Safe Saver",
    "income": 120000,
    "amount": 10000,
    "debt": 500
  }'
```

#### Example 2: High-Risk Applicant (Likely to be Auto-Rejected)

This applicant has a very high DTI ratio.

```bash
curl -X POST http://localhost:8080/api/loan/submit 
  -H "Content-Type: application/json" 
  -d '{
    "name": "Risky Borrower",
    "income": 40000,
    "amount": 30000,
    "debt": 2000
  }'
```

#### Example 3: Borderline Applicant (Likely for Manual Review)

This applicant's DTI is in a moderate range, warranting a closer look.

```bash
curl -X POST http://localhost:8080/api/loan/submit 
  -H "Content-Type: application/json" 
  -d '{
    "name": "Middle Grounder",
    "income": 80000,
    "amount": 50000,
    "debt": 2800
  }'
```

After submitting, you can check the `loan_application` table.
