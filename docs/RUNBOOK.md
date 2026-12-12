# Runbook: from zero to deployed (and the evidence to capture)

Work through the steps in order. 📸 marks a screenshot for the report. The number in brackets is the submission item it covers.

## 0. Install tools (about 15 min)

- PHP 8.3+, Composer, Node 22, Git
- Terraform 1.10 or newer (CI uses 1.17.3): https://developer.hashicorp.com/terraform/install
- AWS CLI v2, signed in as an admin of your **own** account (`aws configure`, or `aws configure sso`). These local credentials are used **once**, for the bootstrap only.

## 1. Run the app locally (about 15 min)

```bash
composer install            # creates composer.lock — commit it
cp .env.example .env && php artisan key:generate
touch database/database.sqlite && php artisan migrate --seed
npm install && npm run build
vendor/bin/pint             # auto-fix code style so CI's style check passes
php artisan test            # 📸 all tests green  [Item 5a]
php artisan serve           # 📸 homepage, announcements, resources, admin in the browser  [Item 2]
```

Log in at `/admin/login` with `admin@portal.test` / `change-me-please` (from `.env`).

## 2. Create the GitHub repository

```bash
git init -b main
git add . && git commit -m "Initial portal, Terraform and pipelines"
gh repo create cloud-portal --public --source . --push     # or create it on github.com and push
```

Pushing to `main` before step 4 makes the Deploy workflow fail, because AWS isn't connected yet. That's harmless. If you like, hold the push until step 4 is done.

## 3. Bootstrap AWS (run once, from your laptop) (about 10 min)

```bash
cd infra/bootstrap
cp terraform.tfvars.example terraform.tfvars     # set github_owner and github_repo
terraform fmt -recursive ..                      # 📸 [Item 5]
terraform init                                   # 📸
terraform validate                               # 📸
terraform plan                                   # 📸
terraform apply                                  # type "yes"  📸 [Item 5]
terraform output                                 # copy the three values
```

Also run `terraform init -backend=false && terraform validate` inside `infra/app`, then commit both `.terraform.lock.hcl` files.

## 4. Connect GitHub to AWS

GitHub → repo → Settings → Secrets and variables → Actions → **Variables** tab → New repository variable:

| Name | Value |
|---|---|
| `AWS_ROLE_ARN` | `github_actions_role_arn` output |
| `AWS_REGION` | `eu-west-1` (or the region you chose) |
| `TF_STATE_BUCKET` | `tf_state_bucket` output |

📸 The variables page, which shows there are **no secrets** [Item 8]
📸 IAM → Identity providers → `token.actions.githubusercontent.com` [Item 8]
📸 IAM → Roles → `quantum-portal-github-actions` → Trust relationships tab, showing the `sub` condition [Item 8]

## 5. First deployment

Push to `main` (or Actions → Deploy → Run workflow). It takes about 8–12 minutes on the first run, because the server installs PHP.

📸 Deploy run graph: Verify → Provision → Build and deploy → Smoke test, all green [Item 7]
📸 "Configure AWS credentials (OIDC)" step log and the `aws sts get-caller-identity` output (an assumed-role ARN, not a user) [Item 8]
📸 `terraform apply` log with `Apply complete!` [Item 5]
📸 The live portal at `app_url`, with the build SHA in the footer [Item 2]
📸 The S3 website URL status page [Item 3c]
📸 AWS console: EC2 instance with tags, S3 buckets, SSM parameters, Systems Manager → Run Command history, and your account name/ID in the top-right corner [Item 6]

Get the admin password:
```bash
aws ssm get-parameter --with-decryption --name /quantum-portal/prod/admin_password --query Parameter.Value --output text
```

## 6. Prove a change deploys automatically [Item 4e / 5b, submission 9]

1. Note the current footer, for example `v1.0.1 | build a1b2c3d`.
2. Edit `resources/views/pages/home.blade.php` and change the hero sentence (for example, add "Updated via CI/CD").
3. `git commit -am "Update homepage headline" && git push`
4. 📸 The new Deploy run, then the live page with the new text, new version and new SHA, plus the `/health` JSON.

## 7. Controlled failure tests [Item 4f / 5c / 5d]

Do these on a branch with a pull request, so `main` stays deployable:

```bash
git checkout -b failure-test
```

**A. Failing application test**
- In `tests/Feature/HomePageTest.php`, change `->assertSee('One place for every')` to `->assertSee('This text does not exist')`.
- Commit, push and open a PR. 📸 CI's **Application tests** job is red and the log shows `Failed asserting that ... contains "This text does not exist"`.
- *Why it's safe:* deploy only runs on `main`, and `needs:` blocks every later job.
- *Fix:* revert the assertion, push again, and 📸 CI is green.

**B. Invalid Terraform configuration**
- In `infra/app/ec2.tf`, change `instance_type = var.instance_type` to `instance_type = var.instance_size` (an undeclared variable).
- Push. 📸 **Terraform validation** fails at `terraform validate` with `Reference to undeclared input variable`.
- *Fix:* restore the line and push. 📸 Green.

**C. (Optional) Formatting failure:** add extra spaces before an `=` in any `.tf` file. `terraform fmt -check` fails and shows a diff. Fix it with `terraform fmt -recursive infra`.

Close the PR without merging and delete the branch.

## 8. Report and demo

- Use the screenshots above in the 8–12 page report: background, requirements, architecture, implementation, testing, security, cost, conclusions.
- Demo order: architecture diagram → repo tour → `terraform plan` → live site → push a change → watch the pipeline → refreshed footer → failure PR.
- After grading: `cd infra/app && terraform init -backend-config="bucket=<TF_STATE_BUCKET>" && terraform destroy`.

## Troubleshooting

| Symptom | Fix |
|---|---|
| `Not authorized to perform sts:AssumeRoleWithWebIdentity` | `github_owner`/`github_repo` in `terraform.tfvars` must exactly match the repo (case-sensitive). Re-apply the bootstrap. |
| Bootstrap fails with `EntityAlreadyExists` for the OIDC provider | Your account already has GitHub's provider. Import it: `terraform import aws_iam_openid_connect_provider.github arn:aws:iam::<ACCOUNT_ID>:oidc-provider/token.actions.githubusercontent.com`, then apply again. |
| `PutBucketPolicy ... AccessDenied` on the resources bucket | The account-level S3 Block Public Access setting is on. Go to S3 → Block Public Access settings for this account → turn off "Block public access through new/any public bucket policies", then re-run. |
| CI fails at "Check code style" | Run `vendor/bin/pint` locally, then commit and push. |
| CI fails at `terraform fmt` | Run `terraform fmt -recursive infra`, then commit and push. |
| Deploy waits on "register with SSM" | The first boot takes a few minutes. Check EC2 → instance → Actions → Monitor → Get system log. |
| Site shows "waiting for first deployment" | The SSM deploy step failed. Read its "remote output / remote errors" section in the workflow log. |
