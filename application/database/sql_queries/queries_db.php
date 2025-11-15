<?php

/**
 * SQL query templates for ModelDb
 * o models/model_db.php
 */
return array (
    1 => 'SELECT * FROM company_job JOIN company USING(CompanyID) JOIN job USING(JobID) ORDER BY CompanyName',
    2 => 'SELECT CompanyName, JobTitle, WebsiteName, Salary, Url, DateStamp FROM company_job t1 JOIN company USING(CompanyID) JOIN job_title t2 USING(JobID) JOIN website t3 ON t3.JobTitleID = t2.JobTitleID AND t3.CompanyID = t1.CompanyID WHERE t1.CompanyJobID = :CompanyJobID ORDER BY Salary DESC',
    3 => 'SELECT CompanyID FROM company WHERE CompanyName = :CompanyName',
    4 => 'INSERT INTO company (CompanyName) VALUES (:CompanyName)',
    5 => 'SELECT JobID FROM job WHERE JobName = :JobName',
    6 => 'SELECT JobTitleID FROM job_title WHERE JobID = :JobID',
    7 => 'INSERT INTO job (JobName) VALUES (:JobName)',
    8 => 'INSERT INTO job_title (JobID, JobTitle) VALUES (:JobID, :JobTitle)',
    9 => 'SELECT CompanyJobID FROM company_job WHERE CompanyID = :CompanyID AND JobID = :JobID',
    10 => 'INSERT INTO company_job (CompanyID, JobID) VALUES (:CompanyID, :JobID)',
    11 => 'SELECT WebsiteID FROM website WHERE JobTitleID = :JobTitleID AND CompanyID = :CompanyID AND WebsiteName = :WebsiteName',
    12 => 'UPDATE website SET Salary = :Salary, Url = :Url, DateStamp = :DateStamp WHERE WebsiteID = :WebsiteID',
    13 => 'INSERT INTO website (JobTitleID, CompanyID, WebsiteName, Salary, Url, DateStamp) VALUES (:JobTitleID, :CompanyID, :WebsiteName, :Salary, :Url, :DateStamp)',
);
