variable "aws_region" {
  description = "AWS region for all resources."
  type        = string
  default     = "eu-west-1"
}

variable "project" {
  description = "Short project name used as a prefix for every resource."
  type        = string
  default     = "quantum-portal"
}

variable "environment" {
  description = "Deployment environment name."
  type        = string
  default     = "prod"

  validation {
    condition     = contains(["dev", "staging", "prod"], var.environment)
    error_message = "environment must be dev, staging or prod."
  }
}

variable "instance_type" {
  description = "EC2 instance size for the Laravel web server."
  type        = string
  default     = "t3.micro"
}

variable "root_volume_size" {
  description = "Root disk size in GiB."
  type        = number
  default     = 12
}

variable "admin_email" {
  description = "Email address of the seeded portal administrator."
  type        = string
  default     = "admin@portal.test"
}

variable "owner" {
  description = "Owner tag value (your name or student number)."
  type        = string
  default     = "allan"
}
