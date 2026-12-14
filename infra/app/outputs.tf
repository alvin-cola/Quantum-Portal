output "app_url" {
  description = "Public HTTPS URL of the portal (CloudFront). Share this one."
  value       = "https://${aws_cloudfront_distribution.portal.domain_name}"
}

output "origin_url" {
  description = "Direct HTTP address of the EC2 web server (origin behind CloudFront)."
  value       = "http://${aws_eip.web.public_ip}"
}

output "cloudfront_distribution_id" {
  description = "CloudFront distribution id."
  value       = aws_cloudfront_distribution.portal.id
}

output "resources_website_url" {
  description = "S3 static website endpoint for public resources."
  value       = "http://${aws_s3_bucket_website_configuration.resources.website_endpoint}"
}

output "resources_bucket" {
  description = "Name of the public resources bucket."
  value       = aws_s3_bucket.resources.bucket
}

output "artifacts_bucket" {
  description = "Name of the private release artifacts bucket."
  value       = aws_s3_bucket.artifacts.bucket
}

output "instance_id" {
  description = "EC2 instance id (deployments target it through SSM)."
  value       = aws_instance.web.id
}

output "param_prefix" {
  description = "SSM Parameter Store prefix holding application secrets."
  value       = local.param_prefix
}

output "admin_password_parameter" {
  description = "Read the admin password with: aws ssm get-parameter --with-decryption --name <this>"
  value       = aws_ssm_parameter.admin_password.name
}
