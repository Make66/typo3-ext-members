CREATE TABLE fe_users (
	tx_members_highschool varchar(255) DEFAULT '' NOT NULL,
	tx_members_institut varchar(255) DEFAULT '' NOT NULL,
	tx_members_denomination varchar(255) DEFAULT '' NOT NULL,
	tx_members_role varchar(255) DEFAULT '' NOT NULL,
	tx_members_linkedin varchar(255) DEFAULT '' NOT NULL,
	tx_members_gender varchar(20) DEFAULT '' NOT NULL,
	tx_members_profile varchar(1024) DEFAULT '' NOT NULL,
	tx_members_superpower text,
	tx_members_teaching_project text,
	tx_members_teaching_project_link varchar(1024) DEFAULT '' NOT NULL,
	tx_members_austausch text,
	tx_members_degree_program int(11) unsigned DEFAULT '0' NOT NULL,
	tx_members_areas_of_teaching int(11) unsigned DEFAULT '0' NOT NULL,
	tx_members_expertise int(11) unsigned DEFAULT '0' NOT NULL
);
