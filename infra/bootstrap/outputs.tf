output "github_actions_role_arn" {
  description = "Save as the GitHub repository variable AWS_ROLE_ARN."
  value       = aws_iam_role.github_actions.arn
}

output "tf_state_bucket" {
  description = "Save as the GitHub repository variable TF_STATE_BUCKET."
  value       = aws_s3_bucket.tfstate.bucket
}

output "aws_region" {
  description = "Save as the GitHub repository variable AWS_REGION."
  value       = var.aws_region
}
