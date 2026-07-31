<?php
// This file is part of Moodle - https://moodle.org/
//
// Moodle is free software: you can redistribute it and/or modify
// it under the terms of the GNU General Public License as published by
// the Free Software Foundation, either version 3 of the License, or
// (at your option) any later version.

namespace local_eatpearson\local;

defined('MOODLE_INTERNAL') || die();

/** Approved E.A.T Pearson course architecture. */
final class architecture {
    /** Return architecture data. */
    public static function get(): array {
        return [
            'categories' => [
                [
                    'idnumber' => 'PED',
                    'name' => 'Pearson Edexcel',
                    'parent' => '',
                    'visible' => 1
                ],
                [
                    'idnumber' => 'PED-IG',
                    'name' => 'International GCSE',
                    'parent' => 'PED',
                    'visible' => 1
                ],
                [
                    'idnumber' => 'PED-IG-MAT',
                    'name' => 'IGCSE Mathematics',
                    'parent' => 'PED-IG',
                    'visible' => 1
                ],
                [
                    'idnumber' => 'PED-IG-COM',
                    'name' => 'IGCSE Computing',
                    'parent' => 'PED-IG',
                    'visible' => 1
                ],
                [
                    'idnumber' => 'PED-IG-SCI',
                    'name' => 'IGCSE Science',
                    'parent' => 'PED-IG',
                    'visible' => 1
                ],
                [
                    'idnumber' => 'PED-IG-PHY',
                    'name' => 'IGCSE Physics',
                    'parent' => 'PED-IG',
                    'visible' => 1
                ],
                [
                    'idnumber' => 'PED-IAL',
                    'name' => 'International Advanced Level',
                    'parent' => 'PED',
                    'visible' => 1
                ],
                [
                    'idnumber' => 'PED-IAL-MAT',
                    'name' => 'IAL Mathematics',
                    'parent' => 'PED-IAL',
                    'visible' => 1
                ],
                [
                    'idnumber' => 'PED-IAL-IT',
                    'name' => 'IAL Information Technology',
                    'parent' => 'PED-IAL',
                    'visible' => 1
                ],
                [
                    'idnumber' => 'PED-IAL-PHY',
                    'name' => 'IAL Physics',
                    'parent' => 'PED-IAL',
                    'visible' => 1
                ],
                [
                    'idnumber' => 'PED-ADMIN',
                    'name' => 'Course Administration',
                    'parent' => 'PED',
                    'visible' => 0
                ],
                [
                    'idnumber' => 'PED-ADMIN-TPL',
                    'name' => 'Master Course Templates',
                    'parent' => 'PED-ADMIN',
                    'visible' => 0
                ],
                [
                    'idnumber' => 'PED-ADMIN-QB',
                    'name' => 'Master Question Banks',
                    'parent' => 'PED-ADMIN',
                    'visible' => 0
                ],
                [
                    'idnumber' => 'PED-ADMIN-QA',
                    'name' => 'Staff Training and Quality Assurance',
                    'parent' => 'PED-ADMIN',
                    'visible' => 0
                ],
                [
                    'idnumber' => 'PED-ADMIN-ARCHIVE',
                    'name' => 'Archive and Retired Specifications',
                    'parent' => 'PED-ADMIN',
                    'visible' => 0
                ]
            ],
            'courses' => [
                [
                    'courseid' => 'IG-MAT-4MA1-F',
                    'fullname' => 'International GCSE Mathematics A - Foundation',
                    'shortname' => 'IG-MAT-4MA1-F',
                    'idnumber' => 'PED_IG_MAT_4MA1_F',
                    'category' => 'PED-IG-MAT',
                    'visible' => 1,
                    'sections' => [
                        [
                            'name' => '00 Start Here',
                            'summary' => 'Welcome, course guide, navigation, contact method, live-session link, required materials and diagnostic instructions.',
                            'visible' => 1
                        ],
                        [
                            'name' => '01 Specification and Course Map',
                            'summary' => 'Qualification overview, assessment objectives, specification map, command words, formula or data sheets and course calendar.',
                            'visible' => 1
                        ],
                        [
                            'name' => '02 Baseline Diagnostic',
                            'summary' => 'Initial diagnostic, prerequisite check, self-evaluation and recommended support pathway.',
                            'visible' => 1
                        ],
                        [
                            'name' => '1 Numbers and the Number System',
                            'summary' => 'Number skills and problem solving, adapted to Foundation or Higher route.',
                            'visible' => 1
                        ],
                        [
                            'name' => '2 Equations, Formulae and Identities',
                            'summary' => 'Algebra, equations, formulae, identities and manipulation.',
                            'visible' => 1
                        ],
                        [
                            'name' => '3 Sequences, Functions and Graphs',
                            'summary' => 'Sequences, functions, transformations and graph interpretation.',
                            'visible' => 1
                        ],
                        [
                            'name' => '4 Geometry and Trigonometry',
                            'summary' => 'Geometry, measure, trigonometry and proof as appropriate.',
                            'visible' => 1
                        ],
                        [
                            'name' => '5 Vectors and Transformation Geometry',
                            'summary' => 'Transformations and vector methods.',
                            'visible' => 1
                        ],
                        [
                            'name' => '6 Statistics and Probability',
                            'summary' => 'Data handling, statistical reasoning and probability.',
                            'visible' => 1
                        ],
                        [
                            'name' => 'Practical and Skills Centre',
                            'summary' => 'Practical work, data analysis, uncertainties, graphs, programming or mathematical skills as appropriate.',
                            'visible' => 1
                        ],
                        [
                            'name' => 'Past-Paper Practice',
                            'summary' => 'Topic tests, ExamWizard sets and filtered past-paper quizzes.',
                            'visible' => 1
                        ],
                        [
                            'name' => 'Full Papers and Mock Exams',
                            'summary' => 'Timed papers, mock windows, submissions, delayed mark-scheme release and examiner-report reflection.',
                            'visible' => 1
                        ],
                        [
                            'name' => 'Revision and Intervention',
                            'summary' => 'Knowledge organisers, formula practice, common errors, targeted quizzes and personalised remediation.',
                            'visible' => 1
                        ],
                        [
                            'name' => 'Progress and Reports',
                            'summary' => 'Completion summary, quiz analytics, topic accuracy, teacher feedback and student reflection.',
                            'visible' => 1
                        ],
                        [
                            'name' => '99 Teacher Area',
                            'summary' => 'Hidden moderation notes, answer files, import logs, source register, quality-control checklist and release controls.',
                            'visible' => 0
                        ]
                    ],
                    'bankpaths' => [

                    ],
                    'summary' => 'E.A.T Schools course shell for International GCSE Mathematics A - Foundation. Generated from the approved Pearson Edexcel Moodle architecture.'
                ],
                [
                    'courseid' => 'IG-MAT-4MA1-H',
                    'fullname' => 'International GCSE Mathematics A - Higher',
                    'shortname' => 'IG-MAT-4MA1-H',
                    'idnumber' => 'PED_IG_MAT_4MA1_H',
                    'category' => 'PED-IG-MAT',
                    'visible' => 1,
                    'sections' => [
                        [
                            'name' => '00 Start Here',
                            'summary' => 'Welcome, course guide, navigation, contact method, live-session link, required materials and diagnostic instructions.',
                            'visible' => 1
                        ],
                        [
                            'name' => '01 Specification and Course Map',
                            'summary' => 'Qualification overview, assessment objectives, specification map, command words, formula or data sheets and course calendar.',
                            'visible' => 1
                        ],
                        [
                            'name' => '02 Baseline Diagnostic',
                            'summary' => 'Initial diagnostic, prerequisite check, self-evaluation and recommended support pathway.',
                            'visible' => 1
                        ],
                        [
                            'name' => '1 Numbers and the Number System',
                            'summary' => 'Number skills and problem solving, adapted to Foundation or Higher route.',
                            'visible' => 1
                        ],
                        [
                            'name' => '2 Equations, Formulae and Identities',
                            'summary' => 'Algebra, equations, formulae, identities and manipulation.',
                            'visible' => 1
                        ],
                        [
                            'name' => '3 Sequences, Functions and Graphs',
                            'summary' => 'Sequences, functions, transformations and graph interpretation.',
                            'visible' => 1
                        ],
                        [
                            'name' => '4 Geometry and Trigonometry',
                            'summary' => 'Geometry, measure, trigonometry and proof as appropriate.',
                            'visible' => 1
                        ],
                        [
                            'name' => '5 Vectors and Transformation Geometry',
                            'summary' => 'Transformations and vector methods.',
                            'visible' => 1
                        ],
                        [
                            'name' => '6 Statistics and Probability',
                            'summary' => 'Data handling, statistical reasoning and probability.',
                            'visible' => 1
                        ],
                        [
                            'name' => 'Practical and Skills Centre',
                            'summary' => 'Practical work, data analysis, uncertainties, graphs, programming or mathematical skills as appropriate.',
                            'visible' => 1
                        ],
                        [
                            'name' => 'Past-Paper Practice',
                            'summary' => 'Topic tests, ExamWizard sets and filtered past-paper quizzes.',
                            'visible' => 1
                        ],
                        [
                            'name' => 'Full Papers and Mock Exams',
                            'summary' => 'Timed papers, mock windows, submissions, delayed mark-scheme release and examiner-report reflection.',
                            'visible' => 1
                        ],
                        [
                            'name' => 'Revision and Intervention',
                            'summary' => 'Knowledge organisers, formula practice, common errors, targeted quizzes and personalised remediation.',
                            'visible' => 1
                        ],
                        [
                            'name' => 'Progress and Reports',
                            'summary' => 'Completion summary, quiz analytics, topic accuracy, teacher feedback and student reflection.',
                            'visible' => 1
                        ],
                        [
                            'name' => '99 Teacher Area',
                            'summary' => 'Hidden moderation notes, answer files, import logs, source register, quality-control checklist and release controls.',
                            'visible' => 0
                        ]
                    ],
                    'bankpaths' => [

                    ],
                    'summary' => 'E.A.T Schools course shell for International GCSE Mathematics A - Higher. Generated from the approved Pearson Edexcel Moodle architecture.'
                ],
                [
                    'courseid' => 'IG-MAT-4MA1-QB',
                    'fullname' => 'IGCSE Mathematics A - Master Question Bank',
                    'shortname' => 'IG-MAT-4MA1-QB',
                    'idnumber' => 'PED_IG_MAT_4MA1_QB',
                    'category' => 'PED-ADMIN-QB',
                    'visible' => 0,
                    'sections' => [
                        [
                            'name' => '00 Bank Administration',
                            'summary' => 'Administration and operating rules for IGCSE Mathematics A.',
                            'visible' => 1
                        ],
                        [
                            'name' => '01 Import Staging',
                            'summary' => 'New XML batches remain here until checked.',
                            'visible' => 1
                        ],
                        [
                            'name' => '02 Review and Moderation',
                            'summary' => 'Scientific, mathematical, classification and rendering review.',
                            'visible' => 1
                        ],
                        [
                            'name' => '03 Approved Question Collections',
                            'summary' => 'Only approved question sets may be used in live quizzes.',
                            'visible' => 1
                        ],
                        [
                            'name' => '04 Retired and Archived Questions',
                            'summary' => 'Superseded or specification-retired content.',
                            'visible' => 1
                        ],
                        [
                            'name' => '05 Import Logs and Quality Control',
                            'summary' => 'Batch logs, duplicate checks, reviewer records and corrections.',
                            'visible' => 1
                        ],
                        [
                            'name' => '06 Backup and Release',
                            'summary' => 'Pre-import backups, release versions and rollback records.',
                            'visible' => 1
                        ],
                        [
                            'name' => '99 Teacher Area',
                            'summary' => 'Hidden bank manager notes and protected source references.',
                            'visible' => 0
                        ]
                    ],
                    'bankpaths' => [
                        [
                            '4MA1 Foundation',
                            '1 Numbers and the Number System'
                        ],
                        [
                            '4MA1 Foundation',
                            '1 Numbers and the Number System',
                            'Practice'
                        ],
                        [
                            '4MA1 Foundation',
                            '1 Numbers and the Number System',
                            'Exam-style'
                        ],
                        [
                            '4MA1 Foundation',
                            '1 Numbers and the Number System',
                            'Full-paper source questions'
                        ],
                        [
                            '4MA1 Foundation',
                            '2 Equations, Formulae and Identities'
                        ],
                        [
                            '4MA1 Foundation',
                            '2 Equations, Formulae and Identities',
                            'Practice'
                        ],
                        [
                            '4MA1 Foundation',
                            '2 Equations, Formulae and Identities',
                            'Exam-style'
                        ],
                        [
                            '4MA1 Foundation',
                            '2 Equations, Formulae and Identities',
                            'Full-paper source questions'
                        ],
                        [
                            '4MA1 Foundation',
                            '3 Sequences, Functions and Graphs'
                        ],
                        [
                            '4MA1 Foundation',
                            '3 Sequences, Functions and Graphs',
                            'Practice'
                        ],
                        [
                            '4MA1 Foundation',
                            '3 Sequences, Functions and Graphs',
                            'Exam-style'
                        ],
                        [
                            '4MA1 Foundation',
                            '3 Sequences, Functions and Graphs',
                            'Full-paper source questions'
                        ],
                        [
                            '4MA1 Foundation',
                            '4 Geometry and Trigonometry'
                        ],
                        [
                            '4MA1 Foundation',
                            '4 Geometry and Trigonometry',
                            'Practice'
                        ],
                        [
                            '4MA1 Foundation',
                            '4 Geometry and Trigonometry',
                            'Exam-style'
                        ],
                        [
                            '4MA1 Foundation',
                            '4 Geometry and Trigonometry',
                            'Full-paper source questions'
                        ],
                        [
                            '4MA1 Foundation',
                            '5 Vectors and Transformation Geometry'
                        ],
                        [
                            '4MA1 Foundation',
                            '5 Vectors and Transformation Geometry',
                            'Practice'
                        ],
                        [
                            '4MA1 Foundation',
                            '5 Vectors and Transformation Geometry',
                            'Exam-style'
                        ],
                        [
                            '4MA1 Foundation',
                            '5 Vectors and Transformation Geometry',
                            'Full-paper source questions'
                        ],
                        [
                            '4MA1 Foundation',
                            '6 Statistics and Probability'
                        ],
                        [
                            '4MA1 Foundation',
                            '6 Statistics and Probability',
                            'Practice'
                        ],
                        [
                            '4MA1 Foundation',
                            '6 Statistics and Probability',
                            'Exam-style'
                        ],
                        [
                            '4MA1 Foundation',
                            '6 Statistics and Probability',
                            'Full-paper source questions'
                        ],
                        [
                            '4MA1 Higher',
                            '1 Numbers and the Number System'
                        ],
                        [
                            '4MA1 Higher',
                            '1 Numbers and the Number System',
                            'Practice'
                        ],
                        [
                            '4MA1 Higher',
                            '1 Numbers and the Number System',
                            'Exam-style'
                        ],
                        [
                            '4MA1 Higher',
                            '1 Numbers and the Number System',
                            'Full-paper source questions'
                        ],
                        [
                            '4MA1 Higher',
                            '2 Equations, Formulae and Identities'
                        ],
                        [
                            '4MA1 Higher',
                            '2 Equations, Formulae and Identities',
                            'Practice'
                        ],
                        [
                            '4MA1 Higher',
                            '2 Equations, Formulae and Identities',
                            'Exam-style'
                        ],
                        [
                            '4MA1 Higher',
                            '2 Equations, Formulae and Identities',
                            'Full-paper source questions'
                        ],
                        [
                            '4MA1 Higher',
                            '3 Sequences, Functions and Graphs'
                        ],
                        [
                            '4MA1 Higher',
                            '3 Sequences, Functions and Graphs',
                            'Practice'
                        ],
                        [
                            '4MA1 Higher',
                            '3 Sequences, Functions and Graphs',
                            'Exam-style'
                        ],
                        [
                            '4MA1 Higher',
                            '3 Sequences, Functions and Graphs',
                            'Full-paper source questions'
                        ],
                        [
                            '4MA1 Higher',
                            '4 Geometry and Trigonometry'
                        ],
                        [
                            '4MA1 Higher',
                            '4 Geometry and Trigonometry',
                            'Practice'
                        ],
                        [
                            '4MA1 Higher',
                            '4 Geometry and Trigonometry',
                            'Exam-style'
                        ],
                        [
                            '4MA1 Higher',
                            '4 Geometry and Trigonometry',
                            'Full-paper source questions'
                        ],
                        [
                            '4MA1 Higher',
                            '5 Vectors and Transformation Geometry'
                        ],
                        [
                            '4MA1 Higher',
                            '5 Vectors and Transformation Geometry',
                            'Practice'
                        ],
                        [
                            '4MA1 Higher',
                            '5 Vectors and Transformation Geometry',
                            'Exam-style'
                        ],
                        [
                            '4MA1 Higher',
                            '5 Vectors and Transformation Geometry',
                            'Full-paper source questions'
                        ],
                        [
                            '4MA1 Higher',
                            '6 Statistics and Probability'
                        ],
                        [
                            '4MA1 Higher',
                            '6 Statistics and Probability',
                            'Practice'
                        ],
                        [
                            '4MA1 Higher',
                            '6 Statistics and Probability',
                            'Exam-style'
                        ],
                        [
                            '4MA1 Higher',
                            '6 Statistics and Probability',
                            'Full-paper source questions'
                        ]
                    ],
                    'summary' => 'E.A.T Schools course shell for IGCSE Mathematics A - Master Question Bank. Generated from the approved Pearson Edexcel Moodle architecture.'
                ],
                [
                    'courseid' => 'IG-COM-4CP0',
                    'fullname' => 'International GCSE Computer Science',
                    'shortname' => 'IG-COM-4CP0',
                    'idnumber' => 'PED_IG_COM_4CP0',
                    'category' => 'PED-IG-COM',
                    'visible' => 1,
                    'sections' => [
                        [
                            'name' => '00 Start Here',
                            'summary' => 'Welcome, course guide, navigation, contact method, live-session link, required materials and diagnostic instructions.',
                            'visible' => 1
                        ],
                        [
                            'name' => '01 Specification and Course Map',
                            'summary' => 'Qualification overview, assessment objectives, specification map, command words, formula or data sheets and course calendar.',
                            'visible' => 1
                        ],
                        [
                            'name' => '02 Baseline Diagnostic',
                            'summary' => 'Initial diagnostic, prerequisite check, self-evaluation and recommended support pathway.',
                            'visible' => 1
                        ],
                        [
                            'name' => '1 Problem Solving',
                            'summary' => 'Algorithms, decomposition, abstraction, search, sort and trace tables.',
                            'visible' => 1
                        ],
                        [
                            'name' => '2 Programming',
                            'summary' => 'Program structure, constructs, data types, input/output, operators, subprograms, validation, testing and debugging. Default language: Python.',
                            'visible' => 1
                        ],
                        [
                            'name' => '3 Data',
                            'summary' => 'Binary, data representation, storage, compression and encryption.',
                            'visible' => 1
                        ],
                        [
                            'name' => '4 Computers',
                            'summary' => 'Hardware, software, logic, system architecture and operating systems.',
                            'visible' => 1
                        ],
                        [
                            'name' => '5 Communication and the Internet',
                            'summary' => 'Networks, protocols, internet, web and security.',
                            'visible' => 1
                        ],
                        [
                            'name' => '6 The Bigger Picture',
                            'summary' => 'Ethical, legal, environmental, ownership and emerging-technology issues.',
                            'visible' => 1
                        ],
                        [
                            'name' => 'Practical and Skills Centre',
                            'summary' => 'Practical work, data analysis, uncertainties, graphs, programming or mathematical skills as appropriate.',
                            'visible' => 1
                        ],
                        [
                            'name' => 'Past-Paper Practice',
                            'summary' => 'Topic tests, ExamWizard sets and filtered past-paper quizzes.',
                            'visible' => 1
                        ],
                        [
                            'name' => 'Full Papers and Mock Exams',
                            'summary' => 'Timed papers, mock windows, submissions, delayed mark-scheme release and examiner-report reflection.',
                            'visible' => 1
                        ],
                        [
                            'name' => 'Revision and Intervention',
                            'summary' => 'Knowledge organisers, formula practice, common errors, targeted quizzes and personalised remediation.',
                            'visible' => 1
                        ],
                        [
                            'name' => 'Progress and Reports',
                            'summary' => 'Completion summary, quiz analytics, topic accuracy, teacher feedback and student reflection.',
                            'visible' => 1
                        ],
                        [
                            'name' => '99 Teacher Area',
                            'summary' => 'Hidden moderation notes, answer files, import logs, source register, quality-control checklist and release controls.',
                            'visible' => 0
                        ]
                    ],
                    'bankpaths' => [

                    ],
                    'summary' => 'E.A.T Schools course shell for International GCSE Computer Science. Generated from the approved Pearson Edexcel Moodle architecture.'
                ],
                [
                    'courseid' => 'IG-COM-4CP0-LAB',
                    'fullname' => 'IGCSE Computer Science - Programming Lab',
                    'shortname' => 'IG-COM-4CP0-LAB',
                    'idnumber' => 'PED_IG_COM_4CP0_LAB',
                    'category' => 'PED-IG-COM',
                    'visible' => 1,
                    'sections' => [
                        [
                            'name' => '00 Start Here',
                            'summary' => 'Welcome, course guide, navigation, contact method, live-session link, required materials and diagnostic instructions.',
                            'visible' => 1
                        ],
                        [
                            'name' => '01 Specification and Course Map',
                            'summary' => 'Qualification overview, assessment objectives, specification map, command words, formula or data sheets and course calendar.',
                            'visible' => 1
                        ],
                        [
                            'name' => '02 Baseline Diagnostic',
                            'summary' => 'Initial diagnostic, prerequisite check, self-evaluation and recommended support pathway.',
                            'visible' => 1
                        ],
                        [
                            'name' => '01 Environment Setup and Coding Standards',
                            'summary' => 'Python environment, file organisation, naming, comments and submission workflow.',
                            'visible' => 1
                        ],
                        [
                            'name' => '02 Variables, Data Types and Input/Output',
                            'summary' => 'Core Python foundations.',
                            'visible' => 1
                        ],
                        [
                            'name' => '03 Selection',
                            'summary' => 'Boolean logic and conditional structures.',
                            'visible' => 1
                        ],
                        [
                            'name' => '04 Iteration',
                            'summary' => 'Count-controlled and condition-controlled loops.',
                            'visible' => 1
                        ],
                        [
                            'name' => '05 Data Structures',
                            'summary' => 'Strings, lists and suitable data structures.',
                            'visible' => 1
                        ],
                        [
                            'name' => '06 Functions and Subprograms',
                            'summary' => 'Decomposition, parameters, return values and scope.',
                            'visible' => 1
                        ],
                        [
                            'name' => '07 File Handling',
                            'summary' => 'Reading, writing and validating files.',
                            'visible' => 1
                        ],
                        [
                            'name' => '08 Algorithms, Testing and Debugging',
                            'summary' => 'Search, sort, test plans, dry runs and debugging logs.',
                            'visible' => 1
                        ],
                        [
                            'name' => '09 Weekly Coding Challenges',
                            'summary' => 'Progressive programming tasks.',
                            'visible' => 1
                        ],
                        [
                            'name' => '10 Mock Practical Examinations',
                            'summary' => 'Timed Paper 2 preparation.',
                            'visible' => 1
                        ],
                        [
                            'name' => '11 Portfolio and Assignments',
                            'summary' => 'Code submissions, test evidence and reflection.',
                            'visible' => 1
                        ],
                        [
                            'name' => 'Practical and Skills Centre',
                            'summary' => 'Practical work, data analysis, uncertainties, graphs, programming or mathematical skills as appropriate.',
                            'visible' => 1
                        ],
                        [
                            'name' => 'Past-Paper Practice',
                            'summary' => 'Topic tests, ExamWizard sets and filtered past-paper quizzes.',
                            'visible' => 1
                        ],
                        [
                            'name' => 'Full Papers and Mock Exams',
                            'summary' => 'Timed papers, mock windows, submissions, delayed mark-scheme release and examiner-report reflection.',
                            'visible' => 1
                        ],
                        [
                            'name' => 'Revision and Intervention',
                            'summary' => 'Knowledge organisers, formula practice, common errors, targeted quizzes and personalised remediation.',
                            'visible' => 1
                        ],
                        [
                            'name' => 'Progress and Reports',
                            'summary' => 'Completion summary, quiz analytics, topic accuracy, teacher feedback and student reflection.',
                            'visible' => 1
                        ],
                        [
                            'name' => '99 Teacher Area',
                            'summary' => 'Hidden moderation notes, answer files, import logs, source register, quality-control checklist and release controls.',
                            'visible' => 0
                        ]
                    ],
                    'bankpaths' => [

                    ],
                    'summary' => 'E.A.T Schools course shell for IGCSE Computer Science - Programming Lab. Generated from the approved Pearson Edexcel Moodle architecture.'
                ],
                [
                    'courseid' => 'IG-COM-4CP0-QB',
                    'fullname' => 'IGCSE Computer Science - Master Question Bank',
                    'shortname' => 'IG-COM-4CP0-QB',
                    'idnumber' => 'PED_IG_COM_4CP0_QB',
                    'category' => 'PED-ADMIN-QB',
                    'visible' => 0,
                    'sections' => [
                        [
                            'name' => '00 Bank Administration',
                            'summary' => 'Administration and operating rules for IGCSE Computer Science.',
                            'visible' => 1
                        ],
                        [
                            'name' => '01 Import Staging',
                            'summary' => 'New XML batches remain here until checked.',
                            'visible' => 1
                        ],
                        [
                            'name' => '02 Review and Moderation',
                            'summary' => 'Scientific, mathematical, classification and rendering review.',
                            'visible' => 1
                        ],
                        [
                            'name' => '03 Approved Question Collections',
                            'summary' => 'Only approved question sets may be used in live quizzes.',
                            'visible' => 1
                        ],
                        [
                            'name' => '04 Retired and Archived Questions',
                            'summary' => 'Superseded or specification-retired content.',
                            'visible' => 1
                        ],
                        [
                            'name' => '05 Import Logs and Quality Control',
                            'summary' => 'Batch logs, duplicate checks, reviewer records and corrections.',
                            'visible' => 1
                        ],
                        [
                            'name' => '06 Backup and Release',
                            'summary' => 'Pre-import backups, release versions and rollback records.',
                            'visible' => 1
                        ],
                        [
                            'name' => '99 Teacher Area',
                            'summary' => 'Hidden bank manager notes and protected source references.',
                            'visible' => 0
                        ]
                    ],
                    'bankpaths' => [
                        [
                            '4CP0',
                            '1 Problem Solving'
                        ],
                        [
                            '4CP0',
                            '1 Problem Solving',
                            'Practice'
                        ],
                        [
                            '4CP0',
                            '1 Problem Solving',
                            'Exam-style'
                        ],
                        [
                            '4CP0',
                            '1 Problem Solving',
                            'Full-paper source questions'
                        ],
                        [
                            '4CP0',
                            '2 Programming'
                        ],
                        [
                            '4CP0',
                            '2 Programming',
                            'Practice'
                        ],
                        [
                            '4CP0',
                            '2 Programming',
                            'Exam-style'
                        ],
                        [
                            '4CP0',
                            '2 Programming',
                            'Full-paper source questions'
                        ],
                        [
                            '4CP0',
                            '3 Data'
                        ],
                        [
                            '4CP0',
                            '3 Data',
                            'Practice'
                        ],
                        [
                            '4CP0',
                            '3 Data',
                            'Exam-style'
                        ],
                        [
                            '4CP0',
                            '3 Data',
                            'Full-paper source questions'
                        ],
                        [
                            '4CP0',
                            '4 Computers'
                        ],
                        [
                            '4CP0',
                            '4 Computers',
                            'Practice'
                        ],
                        [
                            '4CP0',
                            '4 Computers',
                            'Exam-style'
                        ],
                        [
                            '4CP0',
                            '4 Computers',
                            'Full-paper source questions'
                        ],
                        [
                            '4CP0',
                            '5 Communication and the Internet'
                        ],
                        [
                            '4CP0',
                            '5 Communication and the Internet',
                            'Practice'
                        ],
                        [
                            '4CP0',
                            '5 Communication and the Internet',
                            'Exam-style'
                        ],
                        [
                            '4CP0',
                            '5 Communication and the Internet',
                            'Full-paper source questions'
                        ],
                        [
                            '4CP0',
                            '6 The Bigger Picture'
                        ],
                        [
                            '4CP0',
                            '6 The Bigger Picture',
                            'Practice'
                        ],
                        [
                            '4CP0',
                            '6 The Bigger Picture',
                            'Exam-style'
                        ],
                        [
                            '4CP0',
                            '6 The Bigger Picture',
                            'Full-paper source questions'
                        ],
                        [
                            '4CP0 Programming Lab',
                            '01 Environment Setup and Coding Standards'
                        ],
                        [
                            '4CP0 Programming Lab',
                            '01 Environment Setup and Coding Standards',
                            'Practice'
                        ],
                        [
                            '4CP0 Programming Lab',
                            '01 Environment Setup and Coding Standards',
                            'Exam-style'
                        ],
                        [
                            '4CP0 Programming Lab',
                            '01 Environment Setup and Coding Standards',
                            'Full-paper source questions'
                        ],
                        [
                            '4CP0 Programming Lab',
                            '02 Variables, Data Types and Input/Output'
                        ],
                        [
                            '4CP0 Programming Lab',
                            '02 Variables, Data Types and Input/Output',
                            'Practice'
                        ],
                        [
                            '4CP0 Programming Lab',
                            '02 Variables, Data Types and Input/Output',
                            'Exam-style'
                        ],
                        [
                            '4CP0 Programming Lab',
                            '02 Variables, Data Types and Input/Output',
                            'Full-paper source questions'
                        ],
                        [
                            '4CP0 Programming Lab',
                            '03 Selection'
                        ],
                        [
                            '4CP0 Programming Lab',
                            '03 Selection',
                            'Practice'
                        ],
                        [
                            '4CP0 Programming Lab',
                            '03 Selection',
                            'Exam-style'
                        ],
                        [
                            '4CP0 Programming Lab',
                            '03 Selection',
                            'Full-paper source questions'
                        ],
                        [
                            '4CP0 Programming Lab',
                            '04 Iteration'
                        ],
                        [
                            '4CP0 Programming Lab',
                            '04 Iteration',
                            'Practice'
                        ],
                        [
                            '4CP0 Programming Lab',
                            '04 Iteration',
                            'Exam-style'
                        ],
                        [
                            '4CP0 Programming Lab',
                            '04 Iteration',
                            'Full-paper source questions'
                        ],
                        [
                            '4CP0 Programming Lab',
                            '05 Data Structures'
                        ],
                        [
                            '4CP0 Programming Lab',
                            '05 Data Structures',
                            'Practice'
                        ],
                        [
                            '4CP0 Programming Lab',
                            '05 Data Structures',
                            'Exam-style'
                        ],
                        [
                            '4CP0 Programming Lab',
                            '05 Data Structures',
                            'Full-paper source questions'
                        ],
                        [
                            '4CP0 Programming Lab',
                            '06 Functions and Subprograms'
                        ],
                        [
                            '4CP0 Programming Lab',
                            '06 Functions and Subprograms',
                            'Practice'
                        ],
                        [
                            '4CP0 Programming Lab',
                            '06 Functions and Subprograms',
                            'Exam-style'
                        ],
                        [
                            '4CP0 Programming Lab',
                            '06 Functions and Subprograms',
                            'Full-paper source questions'
                        ],
                        [
                            '4CP0 Programming Lab',
                            '07 File Handling'
                        ],
                        [
                            '4CP0 Programming Lab',
                            '07 File Handling',
                            'Practice'
                        ],
                        [
                            '4CP0 Programming Lab',
                            '07 File Handling',
                            'Exam-style'
                        ],
                        [
                            '4CP0 Programming Lab',
                            '07 File Handling',
                            'Full-paper source questions'
                        ],
                        [
                            '4CP0 Programming Lab',
                            '08 Algorithms, Testing and Debugging'
                        ],
                        [
                            '4CP0 Programming Lab',
                            '08 Algorithms, Testing and Debugging',
                            'Practice'
                        ],
                        [
                            '4CP0 Programming Lab',
                            '08 Algorithms, Testing and Debugging',
                            'Exam-style'
                        ],
                        [
                            '4CP0 Programming Lab',
                            '08 Algorithms, Testing and Debugging',
                            'Full-paper source questions'
                        ],
                        [
                            '4CP0 Programming Lab',
                            '09 Weekly Coding Challenges'
                        ],
                        [
                            '4CP0 Programming Lab',
                            '09 Weekly Coding Challenges',
                            'Practice'
                        ],
                        [
                            '4CP0 Programming Lab',
                            '09 Weekly Coding Challenges',
                            'Exam-style'
                        ],
                        [
                            '4CP0 Programming Lab',
                            '09 Weekly Coding Challenges',
                            'Full-paper source questions'
                        ],
                        [
                            '4CP0 Programming Lab',
                            '10 Mock Practical Examinations'
                        ],
                        [
                            '4CP0 Programming Lab',
                            '10 Mock Practical Examinations',
                            'Practice'
                        ],
                        [
                            '4CP0 Programming Lab',
                            '10 Mock Practical Examinations',
                            'Exam-style'
                        ],
                        [
                            '4CP0 Programming Lab',
                            '10 Mock Practical Examinations',
                            'Full-paper source questions'
                        ],
                        [
                            '4CP0 Programming Lab',
                            '11 Portfolio and Assignments'
                        ],
                        [
                            '4CP0 Programming Lab',
                            '11 Portfolio and Assignments',
                            'Practice'
                        ],
                        [
                            '4CP0 Programming Lab',
                            '11 Portfolio and Assignments',
                            'Exam-style'
                        ],
                        [
                            '4CP0 Programming Lab',
                            '11 Portfolio and Assignments',
                            'Full-paper source questions'
                        ]
                    ],
                    'summary' => 'E.A.T Schools course shell for IGCSE Computer Science - Master Question Bank. Generated from the approved Pearson Edexcel Moodle architecture.'
                ],
                [
                    'courseid' => 'IG-SCI-4SS0',
                    'fullname' => 'International GCSE Science - Single Award',
                    'shortname' => 'IG-SCI-4SS0',
                    'idnumber' => 'PED_IG_SCI_4SS0',
                    'category' => 'PED-IG-SCI',
                    'visible' => 1,
                    'sections' => [
                        [
                            'name' => '00 Start Here',
                            'summary' => 'Welcome, course guide, navigation, contact method, live-session link, required materials and diagnostic instructions.',
                            'visible' => 1
                        ],
                        [
                            'name' => '01 Specification and Course Map',
                            'summary' => 'Qualification overview, assessment objectives, specification map, command words, formula or data sheets and course calendar.',
                            'visible' => 1
                        ],
                        [
                            'name' => '02 Baseline Diagnostic',
                            'summary' => 'Initial diagnostic, prerequisite check, self-evaluation and recommended support pathway.',
                            'visible' => 1
                        ],
                        [
                            'name' => 'Biology 1 - Nature and Variety of Living Organisms',
                            'summary' => 'Biology content group 1.',
                            'visible' => 1
                        ],
                        [
                            'name' => 'Biology 2 - Structure and Functions in Living Organisms',
                            'summary' => 'Biology content group 2.',
                            'visible' => 1
                        ],
                        [
                            'name' => 'Biology 3 - Reproduction and Inheritance',
                            'summary' => 'Biology content group 3.',
                            'visible' => 1
                        ],
                        [
                            'name' => 'Biology 4 - Ecology and the Environment',
                            'summary' => 'Biology content group 4.',
                            'visible' => 1
                        ],
                        [
                            'name' => 'Biology 5 - Use of Biological Resources',
                            'summary' => 'Biology content group 5.',
                            'visible' => 1
                        ],
                        [
                            'name' => 'Chemistry 1 - Principles of Chemistry',
                            'summary' => 'Chemistry content group 1.',
                            'visible' => 1
                        ],
                        [
                            'name' => 'Chemistry 2 - Inorganic Chemistry',
                            'summary' => 'Chemistry content group 2.',
                            'visible' => 1
                        ],
                        [
                            'name' => 'Chemistry 3 - Physical Chemistry',
                            'summary' => 'Chemistry content group 3.',
                            'visible' => 1
                        ],
                        [
                            'name' => 'Chemistry 4 - Organic Chemistry',
                            'summary' => 'Chemistry content group 4.',
                            'visible' => 1
                        ],
                        [
                            'name' => 'Physics 1 - Forces and Motion',
                            'summary' => 'Physics content group 1.',
                            'visible' => 1
                        ],
                        [
                            'name' => 'Physics 2 - Electricity',
                            'summary' => 'Physics content group 2.',
                            'visible' => 1
                        ],
                        [
                            'name' => 'Physics 3 - Waves',
                            'summary' => 'Physics content group 3.',
                            'visible' => 1
                        ],
                        [
                            'name' => 'Physics 4 - Energy Resources and Energy Transfer',
                            'summary' => 'Physics content group 4.',
                            'visible' => 1
                        ],
                        [
                            'name' => 'Physics 5 - Solids, Liquids and Gases',
                            'summary' => 'Physics content group 5.',
                            'visible' => 1
                        ],
                        [
                            'name' => 'Physics 6 - Magnetism and Electromagnetism',
                            'summary' => 'Physics content group 6.',
                            'visible' => 1
                        ],
                        [
                            'name' => 'Physics 7 - Radioactivity and Particles',
                            'summary' => 'Physics content group 7.',
                            'visible' => 1
                        ],
                        [
                            'name' => 'Physics 8 - Astrophysics',
                            'summary' => 'Physics content group 8.',
                            'visible' => 1
                        ],
                        [
                            'name' => 'Practical and Skills Centre',
                            'summary' => 'Practical work, data analysis, uncertainties, graphs, programming or mathematical skills as appropriate.',
                            'visible' => 1
                        ],
                        [
                            'name' => 'Past-Paper Practice',
                            'summary' => 'Topic tests, ExamWizard sets and filtered past-paper quizzes.',
                            'visible' => 1
                        ],
                        [
                            'name' => 'Full Papers and Mock Exams',
                            'summary' => 'Timed papers, mock windows, submissions, delayed mark-scheme release and examiner-report reflection.',
                            'visible' => 1
                        ],
                        [
                            'name' => 'Revision and Intervention',
                            'summary' => 'Knowledge organisers, formula practice, common errors, targeted quizzes and personalised remediation.',
                            'visible' => 1
                        ],
                        [
                            'name' => 'Progress and Reports',
                            'summary' => 'Completion summary, quiz analytics, topic accuracy, teacher feedback and student reflection.',
                            'visible' => 1
                        ],
                        [
                            'name' => '99 Teacher Area',
                            'summary' => 'Hidden moderation notes, answer files, import logs, source register, quality-control checklist and release controls.',
                            'visible' => 0
                        ]
                    ],
                    'bankpaths' => [

                    ],
                    'summary' => 'E.A.T Schools course shell for International GCSE Science - Single Award. Generated from the approved Pearson Edexcel Moodle architecture.'
                ],
                [
                    'courseid' => 'IG-SCI-4SD0',
                    'fullname' => 'International GCSE Science - Double Award',
                    'shortname' => 'IG-SCI-4SD0',
                    'idnumber' => 'PED_IG_SCI_4SD0',
                    'category' => 'PED-IG-SCI',
                    'visible' => 1,
                    'sections' => [
                        [
                            'name' => '00 Start Here',
                            'summary' => 'Welcome, course guide, navigation, contact method, live-session link, required materials and diagnostic instructions.',
                            'visible' => 1
                        ],
                        [
                            'name' => '01 Specification and Course Map',
                            'summary' => 'Qualification overview, assessment objectives, specification map, command words, formula or data sheets and course calendar.',
                            'visible' => 1
                        ],
                        [
                            'name' => '02 Baseline Diagnostic',
                            'summary' => 'Initial diagnostic, prerequisite check, self-evaluation and recommended support pathway.',
                            'visible' => 1
                        ],
                        [
                            'name' => 'Biology 1 - Nature and Variety of Living Organisms',
                            'summary' => 'Biology content group 1.',
                            'visible' => 1
                        ],
                        [
                            'name' => 'Biology 2 - Structure and Functions in Living Organisms',
                            'summary' => 'Biology content group 2.',
                            'visible' => 1
                        ],
                        [
                            'name' => 'Biology 3 - Reproduction and Inheritance',
                            'summary' => 'Biology content group 3.',
                            'visible' => 1
                        ],
                        [
                            'name' => 'Biology 4 - Ecology and the Environment',
                            'summary' => 'Biology content group 4.',
                            'visible' => 1
                        ],
                        [
                            'name' => 'Biology 5 - Use of Biological Resources',
                            'summary' => 'Biology content group 5.',
                            'visible' => 1
                        ],
                        [
                            'name' => 'Chemistry 1 - Principles of Chemistry',
                            'summary' => 'Chemistry content group 1.',
                            'visible' => 1
                        ],
                        [
                            'name' => 'Chemistry 2 - Inorganic Chemistry',
                            'summary' => 'Chemistry content group 2.',
                            'visible' => 1
                        ],
                        [
                            'name' => 'Chemistry 3 - Physical Chemistry',
                            'summary' => 'Chemistry content group 3.',
                            'visible' => 1
                        ],
                        [
                            'name' => 'Chemistry 4 - Organic Chemistry',
                            'summary' => 'Chemistry content group 4.',
                            'visible' => 1
                        ],
                        [
                            'name' => 'Physics 1 - Forces and Motion',
                            'summary' => 'Physics content group 1.',
                            'visible' => 1
                        ],
                        [
                            'name' => 'Physics 2 - Electricity',
                            'summary' => 'Physics content group 2.',
                            'visible' => 1
                        ],
                        [
                            'name' => 'Physics 3 - Waves',
                            'summary' => 'Physics content group 3.',
                            'visible' => 1
                        ],
                        [
                            'name' => 'Physics 4 - Energy Resources and Energy Transfer',
                            'summary' => 'Physics content group 4.',
                            'visible' => 1
                        ],
                        [
                            'name' => 'Physics 5 - Solids, Liquids and Gases',
                            'summary' => 'Physics content group 5.',
                            'visible' => 1
                        ],
                        [
                            'name' => 'Physics 6 - Magnetism and Electromagnetism',
                            'summary' => 'Physics content group 6.',
                            'visible' => 1
                        ],
                        [
                            'name' => 'Physics 7 - Radioactivity and Particles',
                            'summary' => 'Physics content group 7.',
                            'visible' => 1
                        ],
                        [
                            'name' => 'Physics 8 - Astrophysics',
                            'summary' => 'Physics content group 8.',
                            'visible' => 1
                        ],
                        [
                            'name' => 'Practical and Skills Centre',
                            'summary' => 'Practical work, data analysis, uncertainties, graphs, programming or mathematical skills as appropriate.',
                            'visible' => 1
                        ],
                        [
                            'name' => 'Past-Paper Practice',
                            'summary' => 'Topic tests, ExamWizard sets and filtered past-paper quizzes.',
                            'visible' => 1
                        ],
                        [
                            'name' => 'Full Papers and Mock Exams',
                            'summary' => 'Timed papers, mock windows, submissions, delayed mark-scheme release and examiner-report reflection.',
                            'visible' => 1
                        ],
                        [
                            'name' => 'Revision and Intervention',
                            'summary' => 'Knowledge organisers, formula practice, common errors, targeted quizzes and personalised remediation.',
                            'visible' => 1
                        ],
                        [
                            'name' => 'Progress and Reports',
                            'summary' => 'Completion summary, quiz analytics, topic accuracy, teacher feedback and student reflection.',
                            'visible' => 1
                        ],
                        [
                            'name' => '99 Teacher Area',
                            'summary' => 'Hidden moderation notes, answer files, import logs, source register, quality-control checklist and release controls.',
                            'visible' => 0
                        ]
                    ],
                    'bankpaths' => [

                    ],
                    'summary' => 'E.A.T Schools course shell for International GCSE Science - Double Award. Generated from the approved Pearson Edexcel Moodle architecture.'
                ],
                [
                    'courseid' => 'IG-SCI-QB',
                    'fullname' => 'IGCSE Science - Master Question Bank',
                    'shortname' => 'IG-SCI-QB',
                    'idnumber' => 'PED_IG_SCI_QB',
                    'category' => 'PED-ADMIN-QB',
                    'visible' => 0,
                    'sections' => [
                        [
                            'name' => '00 Bank Administration',
                            'summary' => 'Administration and operating rules for IGCSE Science.',
                            'visible' => 1
                        ],
                        [
                            'name' => '01 Import Staging',
                            'summary' => 'New XML batches remain here until checked.',
                            'visible' => 1
                        ],
                        [
                            'name' => '02 Review and Moderation',
                            'summary' => 'Scientific, mathematical, classification and rendering review.',
                            'visible' => 1
                        ],
                        [
                            'name' => '03 Approved Question Collections',
                            'summary' => 'Only approved question sets may be used in live quizzes.',
                            'visible' => 1
                        ],
                        [
                            'name' => '04 Retired and Archived Questions',
                            'summary' => 'Superseded or specification-retired content.',
                            'visible' => 1
                        ],
                        [
                            'name' => '05 Import Logs and Quality Control',
                            'summary' => 'Batch logs, duplicate checks, reviewer records and corrections.',
                            'visible' => 1
                        ],
                        [
                            'name' => '06 Backup and Release',
                            'summary' => 'Pre-import backups, release versions and rollback records.',
                            'visible' => 1
                        ],
                        [
                            'name' => '99 Teacher Area',
                            'summary' => 'Hidden bank manager notes and protected source references.',
                            'visible' => 0
                        ]
                    ],
                    'bankpaths' => [
                        [
                            '4SS0',
                            'Biology 1 - Nature and Variety of Living Organisms'
                        ],
                        [
                            '4SS0',
                            'Biology 1 - Nature and Variety of Living Organisms',
                            'Practice'
                        ],
                        [
                            '4SS0',
                            'Biology 1 - Nature and Variety of Living Organisms',
                            'Exam-style'
                        ],
                        [
                            '4SS0',
                            'Biology 1 - Nature and Variety of Living Organisms',
                            'Full-paper source questions'
                        ],
                        [
                            '4SS0',
                            'Biology 2 - Structure and Functions in Living Organisms'
                        ],
                        [
                            '4SS0',
                            'Biology 2 - Structure and Functions in Living Organisms',
                            'Practice'
                        ],
                        [
                            '4SS0',
                            'Biology 2 - Structure and Functions in Living Organisms',
                            'Exam-style'
                        ],
                        [
                            '4SS0',
                            'Biology 2 - Structure and Functions in Living Organisms',
                            'Full-paper source questions'
                        ],
                        [
                            '4SS0',
                            'Biology 3 - Reproduction and Inheritance'
                        ],
                        [
                            '4SS0',
                            'Biology 3 - Reproduction and Inheritance',
                            'Practice'
                        ],
                        [
                            '4SS0',
                            'Biology 3 - Reproduction and Inheritance',
                            'Exam-style'
                        ],
                        [
                            '4SS0',
                            'Biology 3 - Reproduction and Inheritance',
                            'Full-paper source questions'
                        ],
                        [
                            '4SS0',
                            'Biology 4 - Ecology and the Environment'
                        ],
                        [
                            '4SS0',
                            'Biology 4 - Ecology and the Environment',
                            'Practice'
                        ],
                        [
                            '4SS0',
                            'Biology 4 - Ecology and the Environment',
                            'Exam-style'
                        ],
                        [
                            '4SS0',
                            'Biology 4 - Ecology and the Environment',
                            'Full-paper source questions'
                        ],
                        [
                            '4SS0',
                            'Biology 5 - Use of Biological Resources'
                        ],
                        [
                            '4SS0',
                            'Biology 5 - Use of Biological Resources',
                            'Practice'
                        ],
                        [
                            '4SS0',
                            'Biology 5 - Use of Biological Resources',
                            'Exam-style'
                        ],
                        [
                            '4SS0',
                            'Biology 5 - Use of Biological Resources',
                            'Full-paper source questions'
                        ],
                        [
                            '4SS0',
                            'Chemistry 1 - Principles of Chemistry'
                        ],
                        [
                            '4SS0',
                            'Chemistry 1 - Principles of Chemistry',
                            'Practice'
                        ],
                        [
                            '4SS0',
                            'Chemistry 1 - Principles of Chemistry',
                            'Exam-style'
                        ],
                        [
                            '4SS0',
                            'Chemistry 1 - Principles of Chemistry',
                            'Full-paper source questions'
                        ],
                        [
                            '4SS0',
                            'Chemistry 2 - Inorganic Chemistry'
                        ],
                        [
                            '4SS0',
                            'Chemistry 2 - Inorganic Chemistry',
                            'Practice'
                        ],
                        [
                            '4SS0',
                            'Chemistry 2 - Inorganic Chemistry',
                            'Exam-style'
                        ],
                        [
                            '4SS0',
                            'Chemistry 2 - Inorganic Chemistry',
                            'Full-paper source questions'
                        ],
                        [
                            '4SS0',
                            'Chemistry 3 - Physical Chemistry'
                        ],
                        [
                            '4SS0',
                            'Chemistry 3 - Physical Chemistry',
                            'Practice'
                        ],
                        [
                            '4SS0',
                            'Chemistry 3 - Physical Chemistry',
                            'Exam-style'
                        ],
                        [
                            '4SS0',
                            'Chemistry 3 - Physical Chemistry',
                            'Full-paper source questions'
                        ],
                        [
                            '4SS0',
                            'Chemistry 4 - Organic Chemistry'
                        ],
                        [
                            '4SS0',
                            'Chemistry 4 - Organic Chemistry',
                            'Practice'
                        ],
                        [
                            '4SS0',
                            'Chemistry 4 - Organic Chemistry',
                            'Exam-style'
                        ],
                        [
                            '4SS0',
                            'Chemistry 4 - Organic Chemistry',
                            'Full-paper source questions'
                        ],
                        [
                            '4SS0',
                            'Physics 1 - Forces and Motion'
                        ],
                        [
                            '4SS0',
                            'Physics 1 - Forces and Motion',
                            'Practice'
                        ],
                        [
                            '4SS0',
                            'Physics 1 - Forces and Motion',
                            'Exam-style'
                        ],
                        [
                            '4SS0',
                            'Physics 1 - Forces and Motion',
                            'Full-paper source questions'
                        ],
                        [
                            '4SS0',
                            'Physics 2 - Electricity'
                        ],
                        [
                            '4SS0',
                            'Physics 2 - Electricity',
                            'Practice'
                        ],
                        [
                            '4SS0',
                            'Physics 2 - Electricity',
                            'Exam-style'
                        ],
                        [
                            '4SS0',
                            'Physics 2 - Electricity',
                            'Full-paper source questions'
                        ],
                        [
                            '4SS0',
                            'Physics 3 - Waves'
                        ],
                        [
                            '4SS0',
                            'Physics 3 - Waves',
                            'Practice'
                        ],
                        [
                            '4SS0',
                            'Physics 3 - Waves',
                            'Exam-style'
                        ],
                        [
                            '4SS0',
                            'Physics 3 - Waves',
                            'Full-paper source questions'
                        ],
                        [
                            '4SS0',
                            'Physics 4 - Energy Resources and Energy Transfer'
                        ],
                        [
                            '4SS0',
                            'Physics 4 - Energy Resources and Energy Transfer',
                            'Practice'
                        ],
                        [
                            '4SS0',
                            'Physics 4 - Energy Resources and Energy Transfer',
                            'Exam-style'
                        ],
                        [
                            '4SS0',
                            'Physics 4 - Energy Resources and Energy Transfer',
                            'Full-paper source questions'
                        ],
                        [
                            '4SS0',
                            'Physics 5 - Solids, Liquids and Gases'
                        ],
                        [
                            '4SS0',
                            'Physics 5 - Solids, Liquids and Gases',
                            'Practice'
                        ],
                        [
                            '4SS0',
                            'Physics 5 - Solids, Liquids and Gases',
                            'Exam-style'
                        ],
                        [
                            '4SS0',
                            'Physics 5 - Solids, Liquids and Gases',
                            'Full-paper source questions'
                        ],
                        [
                            '4SS0',
                            'Physics 6 - Magnetism and Electromagnetism'
                        ],
                        [
                            '4SS0',
                            'Physics 6 - Magnetism and Electromagnetism',
                            'Practice'
                        ],
                        [
                            '4SS0',
                            'Physics 6 - Magnetism and Electromagnetism',
                            'Exam-style'
                        ],
                        [
                            '4SS0',
                            'Physics 6 - Magnetism and Electromagnetism',
                            'Full-paper source questions'
                        ],
                        [
                            '4SS0',
                            'Physics 7 - Radioactivity and Particles'
                        ],
                        [
                            '4SS0',
                            'Physics 7 - Radioactivity and Particles',
                            'Practice'
                        ],
                        [
                            '4SS0',
                            'Physics 7 - Radioactivity and Particles',
                            'Exam-style'
                        ],
                        [
                            '4SS0',
                            'Physics 7 - Radioactivity and Particles',
                            'Full-paper source questions'
                        ],
                        [
                            '4SS0',
                            'Physics 8 - Astrophysics'
                        ],
                        [
                            '4SS0',
                            'Physics 8 - Astrophysics',
                            'Practice'
                        ],
                        [
                            '4SS0',
                            'Physics 8 - Astrophysics',
                            'Exam-style'
                        ],
                        [
                            '4SS0',
                            'Physics 8 - Astrophysics',
                            'Full-paper source questions'
                        ],
                        [
                            '4SD0',
                            'Biology 1 - Nature and Variety of Living Organisms'
                        ],
                        [
                            '4SD0',
                            'Biology 1 - Nature and Variety of Living Organisms',
                            'Practice'
                        ],
                        [
                            '4SD0',
                            'Biology 1 - Nature and Variety of Living Organisms',
                            'Exam-style'
                        ],
                        [
                            '4SD0',
                            'Biology 1 - Nature and Variety of Living Organisms',
                            'Full-paper source questions'
                        ],
                        [
                            '4SD0',
                            'Biology 2 - Structure and Functions in Living Organisms'
                        ],
                        [
                            '4SD0',
                            'Biology 2 - Structure and Functions in Living Organisms',
                            'Practice'
                        ],
                        [
                            '4SD0',
                            'Biology 2 - Structure and Functions in Living Organisms',
                            'Exam-style'
                        ],
                        [
                            '4SD0',
                            'Biology 2 - Structure and Functions in Living Organisms',
                            'Full-paper source questions'
                        ],
                        [
                            '4SD0',
                            'Biology 3 - Reproduction and Inheritance'
                        ],
                        [
                            '4SD0',
                            'Biology 3 - Reproduction and Inheritance',
                            'Practice'
                        ],
                        [
                            '4SD0',
                            'Biology 3 - Reproduction and Inheritance',
                            'Exam-style'
                        ],
                        [
                            '4SD0',
                            'Biology 3 - Reproduction and Inheritance',
                            'Full-paper source questions'
                        ],
                        [
                            '4SD0',
                            'Biology 4 - Ecology and the Environment'
                        ],
                        [
                            '4SD0',
                            'Biology 4 - Ecology and the Environment',
                            'Practice'
                        ],
                        [
                            '4SD0',
                            'Biology 4 - Ecology and the Environment',
                            'Exam-style'
                        ],
                        [
                            '4SD0',
                            'Biology 4 - Ecology and the Environment',
                            'Full-paper source questions'
                        ],
                        [
                            '4SD0',
                            'Biology 5 - Use of Biological Resources'
                        ],
                        [
                            '4SD0',
                            'Biology 5 - Use of Biological Resources',
                            'Practice'
                        ],
                        [
                            '4SD0',
                            'Biology 5 - Use of Biological Resources',
                            'Exam-style'
                        ],
                        [
                            '4SD0',
                            'Biology 5 - Use of Biological Resources',
                            'Full-paper source questions'
                        ],
                        [
                            '4SD0',
                            'Chemistry 1 - Principles of Chemistry'
                        ],
                        [
                            '4SD0',
                            'Chemistry 1 - Principles of Chemistry',
                            'Practice'
                        ],
                        [
                            '4SD0',
                            'Chemistry 1 - Principles of Chemistry',
                            'Exam-style'
                        ],
                        [
                            '4SD0',
                            'Chemistry 1 - Principles of Chemistry',
                            'Full-paper source questions'
                        ],
                        [
                            '4SD0',
                            'Chemistry 2 - Inorganic Chemistry'
                        ],
                        [
                            '4SD0',
                            'Chemistry 2 - Inorganic Chemistry',
                            'Practice'
                        ],
                        [
                            '4SD0',
                            'Chemistry 2 - Inorganic Chemistry',
                            'Exam-style'
                        ],
                        [
                            '4SD0',
                            'Chemistry 2 - Inorganic Chemistry',
                            'Full-paper source questions'
                        ],
                        [
                            '4SD0',
                            'Chemistry 3 - Physical Chemistry'
                        ],
                        [
                            '4SD0',
                            'Chemistry 3 - Physical Chemistry',
                            'Practice'
                        ],
                        [
                            '4SD0',
                            'Chemistry 3 - Physical Chemistry',
                            'Exam-style'
                        ],
                        [
                            '4SD0',
                            'Chemistry 3 - Physical Chemistry',
                            'Full-paper source questions'
                        ],
                        [
                            '4SD0',
                            'Chemistry 4 - Organic Chemistry'
                        ],
                        [
                            '4SD0',
                            'Chemistry 4 - Organic Chemistry',
                            'Practice'
                        ],
                        [
                            '4SD0',
                            'Chemistry 4 - Organic Chemistry',
                            'Exam-style'
                        ],
                        [
                            '4SD0',
                            'Chemistry 4 - Organic Chemistry',
                            'Full-paper source questions'
                        ],
                        [
                            '4SD0',
                            'Physics 1 - Forces and Motion'
                        ],
                        [
                            '4SD0',
                            'Physics 1 - Forces and Motion',
                            'Practice'
                        ],
                        [
                            '4SD0',
                            'Physics 1 - Forces and Motion',
                            'Exam-style'
                        ],
                        [
                            '4SD0',
                            'Physics 1 - Forces and Motion',
                            'Full-paper source questions'
                        ],
                        [
                            '4SD0',
                            'Physics 2 - Electricity'
                        ],
                        [
                            '4SD0',
                            'Physics 2 - Electricity',
                            'Practice'
                        ],
                        [
                            '4SD0',
                            'Physics 2 - Electricity',
                            'Exam-style'
                        ],
                        [
                            '4SD0',
                            'Physics 2 - Electricity',
                            'Full-paper source questions'
                        ],
                        [
                            '4SD0',
                            'Physics 3 - Waves'
                        ],
                        [
                            '4SD0',
                            'Physics 3 - Waves',
                            'Practice'
                        ],
                        [
                            '4SD0',
                            'Physics 3 - Waves',
                            'Exam-style'
                        ],
                        [
                            '4SD0',
                            'Physics 3 - Waves',
                            'Full-paper source questions'
                        ],
                        [
                            '4SD0',
                            'Physics 4 - Energy Resources and Energy Transfer'
                        ],
                        [
                            '4SD0',
                            'Physics 4 - Energy Resources and Energy Transfer',
                            'Practice'
                        ],
                        [
                            '4SD0',
                            'Physics 4 - Energy Resources and Energy Transfer',
                            'Exam-style'
                        ],
                        [
                            '4SD0',
                            'Physics 4 - Energy Resources and Energy Transfer',
                            'Full-paper source questions'
                        ],
                        [
                            '4SD0',
                            'Physics 5 - Solids, Liquids and Gases'
                        ],
                        [
                            '4SD0',
                            'Physics 5 - Solids, Liquids and Gases',
                            'Practice'
                        ],
                        [
                            '4SD0',
                            'Physics 5 - Solids, Liquids and Gases',
                            'Exam-style'
                        ],
                        [
                            '4SD0',
                            'Physics 5 - Solids, Liquids and Gases',
                            'Full-paper source questions'
                        ],
                        [
                            '4SD0',
                            'Physics 6 - Magnetism and Electromagnetism'
                        ],
                        [
                            '4SD0',
                            'Physics 6 - Magnetism and Electromagnetism',
                            'Practice'
                        ],
                        [
                            '4SD0',
                            'Physics 6 - Magnetism and Electromagnetism',
                            'Exam-style'
                        ],
                        [
                            '4SD0',
                            'Physics 6 - Magnetism and Electromagnetism',
                            'Full-paper source questions'
                        ],
                        [
                            '4SD0',
                            'Physics 7 - Radioactivity and Particles'
                        ],
                        [
                            '4SD0',
                            'Physics 7 - Radioactivity and Particles',
                            'Practice'
                        ],
                        [
                            '4SD0',
                            'Physics 7 - Radioactivity and Particles',
                            'Exam-style'
                        ],
                        [
                            '4SD0',
                            'Physics 7 - Radioactivity and Particles',
                            'Full-paper source questions'
                        ],
                        [
                            '4SD0',
                            'Physics 8 - Astrophysics'
                        ],
                        [
                            '4SD0',
                            'Physics 8 - Astrophysics',
                            'Practice'
                        ],
                        [
                            '4SD0',
                            'Physics 8 - Astrophysics',
                            'Exam-style'
                        ],
                        [
                            '4SD0',
                            'Physics 8 - Astrophysics',
                            'Full-paper source questions'
                        ]
                    ],
                    'summary' => 'E.A.T Schools course shell for IGCSE Science - Master Question Bank. Generated from the approved Pearson Edexcel Moodle architecture.'
                ],
                [
                    'courseid' => 'IG-PHY-4PH1',
                    'fullname' => 'International GCSE Physics - Linear',
                    'shortname' => 'IG-PHY-4PH1',
                    'idnumber' => 'PED_IG_PHY_4PH1',
                    'category' => 'PED-IG-PHY',
                    'visible' => 1,
                    'sections' => [
                        [
                            'name' => '00 Start Here',
                            'summary' => 'Welcome, course guide, navigation, contact method, live-session link, required materials and diagnostic instructions.',
                            'visible' => 1
                        ],
                        [
                            'name' => '01 Specification and Course Map',
                            'summary' => 'Qualification overview, assessment objectives, specification map, command words, formula or data sheets and course calendar.',
                            'visible' => 1
                        ],
                        [
                            'name' => '02 Baseline Diagnostic',
                            'summary' => 'Initial diagnostic, prerequisite check, self-evaluation and recommended support pathway.',
                            'visible' => 1
                        ],
                        [
                            'name' => '1 Forces and Motion',
                            'summary' => 'Units; movement and position; forces, movement, shape and momentum.',
                            'visible' => 1
                        ],
                        [
                            'name' => '2 Electricity',
                            'summary' => 'Mains electricity; energy and voltage in circuits; electric charge.',
                            'visible' => 1
                        ],
                        [
                            'name' => '3 Waves',
                            'summary' => 'Properties of waves; electromagnetic spectrum; light and sound.',
                            'visible' => 1
                        ],
                        [
                            'name' => '4 Energy Resources and Energy Transfers',
                            'summary' => 'Energy transfer; work and power; renewable and non-renewable resources.',
                            'visible' => 1
                        ],
                        [
                            'name' => '5 Solids, Liquids and Gases',
                            'summary' => 'Density and pressure; change of state; ideal gas behaviour.',
                            'visible' => 1
                        ],
                        [
                            'name' => '6 Magnetism and Electromagnetism',
                            'summary' => 'Magnetism; electromagnetism; induction and transformers.',
                            'visible' => 1
                        ],
                        [
                            'name' => '7 Radioactivity and Particles',
                            'summary' => 'Atoms and radiation; half-life; uses and hazards; particle physics.',
                            'visible' => 1
                        ],
                        [
                            'name' => '8 Astrophysics',
                            'summary' => 'Solar system, stars, cosmology and observational evidence.',
                            'visible' => 1
                        ],
                        [
                            'name' => 'Practical and Skills Centre',
                            'summary' => 'Practical work, data analysis, uncertainties, graphs, programming or mathematical skills as appropriate.',
                            'visible' => 1
                        ],
                        [
                            'name' => 'Past-Paper Practice',
                            'summary' => 'Topic tests, ExamWizard sets and filtered past-paper quizzes.',
                            'visible' => 1
                        ],
                        [
                            'name' => 'Full Papers and Mock Exams',
                            'summary' => 'Timed papers, mock windows, submissions, delayed mark-scheme release and examiner-report reflection.',
                            'visible' => 1
                        ],
                        [
                            'name' => 'Revision and Intervention',
                            'summary' => 'Knowledge organisers, formula practice, common errors, targeted quizzes and personalised remediation.',
                            'visible' => 1
                        ],
                        [
                            'name' => 'Progress and Reports',
                            'summary' => 'Completion summary, quiz analytics, topic accuracy, teacher feedback and student reflection.',
                            'visible' => 1
                        ],
                        [
                            'name' => '99 Teacher Area',
                            'summary' => 'Hidden moderation notes, answer files, import logs, source register, quality-control checklist and release controls.',
                            'visible' => 0
                        ]
                    ],
                    'bankpaths' => [

                    ],
                    'summary' => 'E.A.T Schools course shell for International GCSE Physics - Linear. Generated from the approved Pearson Edexcel Moodle architecture.'
                ],
                [
                    'courseid' => 'IG-PHY-4XPH1',
                    'fullname' => 'International GCSE Physics - Modular',
                    'shortname' => 'IG-PHY-4XPH1',
                    'idnumber' => 'PED_IG_PHY_4XPH1',
                    'category' => 'PED-IG-PHY',
                    'visible' => 0,
                    'sections' => [
                        [
                            'name' => '00 Start Here',
                            'summary' => 'Welcome, course guide, navigation, contact method, live-session link, required materials and diagnostic instructions.',
                            'visible' => 1
                        ],
                        [
                            'name' => '01 Specification and Course Map',
                            'summary' => 'Qualification overview, assessment objectives, specification map, command words, formula or data sheets and course calendar.',
                            'visible' => 1
                        ],
                        [
                            'name' => '02 Baseline Diagnostic',
                            'summary' => 'Initial diagnostic, prerequisite check, self-evaluation and recommended support pathway.',
                            'visible' => 1
                        ],
                        [
                            'name' => '1 Forces and Motion',
                            'summary' => 'Units; movement and position; forces, movement, shape and momentum.',
                            'visible' => 1
                        ],
                        [
                            'name' => '2 Electricity',
                            'summary' => 'Mains electricity; energy and voltage in circuits; electric charge.',
                            'visible' => 1
                        ],
                        [
                            'name' => '3 Waves',
                            'summary' => 'Properties of waves; electromagnetic spectrum; light and sound.',
                            'visible' => 1
                        ],
                        [
                            'name' => '4 Energy Resources and Energy Transfers',
                            'summary' => 'Energy transfer; work and power; renewable and non-renewable resources.',
                            'visible' => 1
                        ],
                        [
                            'name' => '5 Solids, Liquids and Gases',
                            'summary' => 'Density and pressure; change of state; ideal gas behaviour.',
                            'visible' => 1
                        ],
                        [
                            'name' => '6 Magnetism and Electromagnetism',
                            'summary' => 'Magnetism; electromagnetism; induction and transformers.',
                            'visible' => 1
                        ],
                        [
                            'name' => '7 Radioactivity and Particles',
                            'summary' => 'Atoms and radiation; half-life; uses and hazards; particle physics.',
                            'visible' => 1
                        ],
                        [
                            'name' => '8 Astrophysics',
                            'summary' => 'Solar system, stars, cosmology and observational evidence.',
                            'visible' => 1
                        ],
                        [
                            'name' => 'Practical and Skills Centre',
                            'summary' => 'Practical work, data analysis, uncertainties, graphs, programming or mathematical skills as appropriate.',
                            'visible' => 1
                        ],
                        [
                            'name' => 'Past-Paper Practice',
                            'summary' => 'Topic tests, ExamWizard sets and filtered past-paper quizzes.',
                            'visible' => 1
                        ],
                        [
                            'name' => 'Full Papers and Mock Exams',
                            'summary' => 'Timed papers, mock windows, submissions, delayed mark-scheme release and examiner-report reflection.',
                            'visible' => 1
                        ],
                        [
                            'name' => 'Revision and Intervention',
                            'summary' => 'Knowledge organisers, formula practice, common errors, targeted quizzes and personalised remediation.',
                            'visible' => 1
                        ],
                        [
                            'name' => 'Progress and Reports',
                            'summary' => 'Completion summary, quiz analytics, topic accuracy, teacher feedback and student reflection.',
                            'visible' => 1
                        ],
                        [
                            'name' => '99 Teacher Area',
                            'summary' => 'Hidden moderation notes, answer files, import logs, source register, quality-control checklist and release controls.',
                            'visible' => 0
                        ]
                    ],
                    'bankpaths' => [

                    ],
                    'summary' => 'Optional hidden shell for Pearson Edexcel International GCSE Physics Modular. Review the current specification before publishing.'
                ],
                [
                    'courseid' => 'IG-PHY-QB',
                    'fullname' => 'IGCSE Physics - Master Question Bank',
                    'shortname' => 'IG-PHY-QB',
                    'idnumber' => 'PED_IG_PHY_QB',
                    'category' => 'PED-ADMIN-QB',
                    'visible' => 0,
                    'sections' => [
                        [
                            'name' => '00 Bank Administration',
                            'summary' => 'Administration and operating rules for IGCSE Physics.',
                            'visible' => 1
                        ],
                        [
                            'name' => '01 Import Staging',
                            'summary' => 'New XML batches remain here until checked.',
                            'visible' => 1
                        ],
                        [
                            'name' => '02 Review and Moderation',
                            'summary' => 'Scientific, mathematical, classification and rendering review.',
                            'visible' => 1
                        ],
                        [
                            'name' => '03 Approved Question Collections',
                            'summary' => 'Only approved question sets may be used in live quizzes.',
                            'visible' => 1
                        ],
                        [
                            'name' => '04 Retired and Archived Questions',
                            'summary' => 'Superseded or specification-retired content.',
                            'visible' => 1
                        ],
                        [
                            'name' => '05 Import Logs and Quality Control',
                            'summary' => 'Batch logs, duplicate checks, reviewer records and corrections.',
                            'visible' => 1
                        ],
                        [
                            'name' => '06 Backup and Release',
                            'summary' => 'Pre-import backups, release versions and rollback records.',
                            'visible' => 1
                        ],
                        [
                            'name' => '99 Teacher Area',
                            'summary' => 'Hidden bank manager notes and protected source references.',
                            'visible' => 0
                        ]
                    ],
                    'bankpaths' => [
                        [
                            '4PH1',
                            '1 Forces and Motion'
                        ],
                        [
                            '4PH1',
                            '1 Forces and Motion',
                            'Practice'
                        ],
                        [
                            '4PH1',
                            '1 Forces and Motion',
                            'Exam-style'
                        ],
                        [
                            '4PH1',
                            '1 Forces and Motion',
                            'Full-paper source questions'
                        ],
                        [
                            '4PH1',
                            '2 Electricity'
                        ],
                        [
                            '4PH1',
                            '2 Electricity',
                            'Practice'
                        ],
                        [
                            '4PH1',
                            '2 Electricity',
                            'Exam-style'
                        ],
                        [
                            '4PH1',
                            '2 Electricity',
                            'Full-paper source questions'
                        ],
                        [
                            '4PH1',
                            '3 Waves'
                        ],
                        [
                            '4PH1',
                            '3 Waves',
                            'Practice'
                        ],
                        [
                            '4PH1',
                            '3 Waves',
                            'Exam-style'
                        ],
                        [
                            '4PH1',
                            '3 Waves',
                            'Full-paper source questions'
                        ],
                        [
                            '4PH1',
                            '4 Energy Resources and Energy Transfers'
                        ],
                        [
                            '4PH1',
                            '4 Energy Resources and Energy Transfers',
                            'Practice'
                        ],
                        [
                            '4PH1',
                            '4 Energy Resources and Energy Transfers',
                            'Exam-style'
                        ],
                        [
                            '4PH1',
                            '4 Energy Resources and Energy Transfers',
                            'Full-paper source questions'
                        ],
                        [
                            '4PH1',
                            '5 Solids, Liquids and Gases'
                        ],
                        [
                            '4PH1',
                            '5 Solids, Liquids and Gases',
                            'Practice'
                        ],
                        [
                            '4PH1',
                            '5 Solids, Liquids and Gases',
                            'Exam-style'
                        ],
                        [
                            '4PH1',
                            '5 Solids, Liquids and Gases',
                            'Full-paper source questions'
                        ],
                        [
                            '4PH1',
                            '6 Magnetism and Electromagnetism'
                        ],
                        [
                            '4PH1',
                            '6 Magnetism and Electromagnetism',
                            'Practice'
                        ],
                        [
                            '4PH1',
                            '6 Magnetism and Electromagnetism',
                            'Exam-style'
                        ],
                        [
                            '4PH1',
                            '6 Magnetism and Electromagnetism',
                            'Full-paper source questions'
                        ],
                        [
                            '4PH1',
                            '7 Radioactivity and Particles'
                        ],
                        [
                            '4PH1',
                            '7 Radioactivity and Particles',
                            'Practice'
                        ],
                        [
                            '4PH1',
                            '7 Radioactivity and Particles',
                            'Exam-style'
                        ],
                        [
                            '4PH1',
                            '7 Radioactivity and Particles',
                            'Full-paper source questions'
                        ],
                        [
                            '4PH1',
                            '8 Astrophysics'
                        ],
                        [
                            '4PH1',
                            '8 Astrophysics',
                            'Practice'
                        ],
                        [
                            '4PH1',
                            '8 Astrophysics',
                            'Exam-style'
                        ],
                        [
                            '4PH1',
                            '8 Astrophysics',
                            'Full-paper source questions'
                        ],
                        [
                            '4PH1',
                            'Paper 1P'
                        ],
                        [
                            '4PH1',
                            'Paper 1P',
                            'Full Papers'
                        ],
                        [
                            '4PH1',
                            'Paper 2P'
                        ],
                        [
                            '4PH1',
                            'Paper 2P',
                            'Full Papers'
                        ]
                    ],
                    'summary' => 'E.A.T Schools course shell for IGCSE Physics - Master Question Bank. Generated from the approved Pearson Edexcel Moodle architecture.'
                ],
                [
                    'courseid' => 'IAL-PHY-HUB',
                    'fullname' => 'International Advanced Level Physics - Programme Hub',
                    'shortname' => 'IAL-PHY-HUB',
                    'idnumber' => 'PED_IAL_PHY_HUB',
                    'category' => 'PED-IAL-PHY',
                    'visible' => 1,
                    'sections' => [
                        [
                            'name' => '00 Start Here',
                            'summary' => 'Welcome and orientation for the IAL Physics programme.',
                            'visible' => 1
                        ],
                        [
                            'name' => '01 Qualification Pathway and Entry Requirements',
                            'summary' => 'Pathway selection, prerequisites, unit combinations and progression guidance.',
                            'visible' => 1
                        ],
                        [
                            'name' => '02 Calendar and Exam Series',
                            'summary' => 'Teaching calendar, January/June/October availability where applicable, deadlines and live-session schedule.',
                            'visible' => 1
                        ],
                        [
                            'name' => '03 Unit Selection and Progress',
                            'summary' => 'Links to unit courses, completion overview and next recommended unit.',
                            'visible' => 1
                        ],
                        [
                            'name' => '04 Live Sessions and Support',
                            'summary' => 'Persistent live-session links, office hours, support clinic and contact method.',
                            'visible' => 1
                        ],
                        [
                            'name' => '05 Overall Reports',
                            'summary' => 'Programme-level progress, mock trend and reflection.',
                            'visible' => 1
                        ],
                        [
                            'name' => '99 Teacher Area',
                            'summary' => 'Hidden administration, moderation, pathway notes and reporting controls.',
                            'visible' => 0
                        ]
                    ],
                    'bankpaths' => [

                    ],
                    'summary' => 'E.A.T Schools course shell for International Advanced Level Physics - Programme Hub. Generated from the approved Pearson Edexcel Moodle architecture.'
                ],
                [
                    'courseid' => 'IAL-PHY-WPH11',
                    'fullname' => 'IAL Physics Unit 1 - Mechanics and Materials',
                    'shortname' => 'IAL-PHY-WPH11',
                    'idnumber' => 'PED_IAL_PHY_WPH11',
                    'category' => 'PED-IAL-PHY',
                    'visible' => 1,
                    'sections' => [
                        [
                            'name' => '00 Start Here',
                            'summary' => 'Welcome, course guide, navigation, contact method, live-session link, required materials and diagnostic instructions.',
                            'visible' => 1
                        ],
                        [
                            'name' => '01 Specification and Course Map',
                            'summary' => 'Qualification overview, assessment objectives, specification map, command words, formula or data sheets and course calendar.',
                            'visible' => 1
                        ],
                        [
                            'name' => '02 Baseline Diagnostic',
                            'summary' => 'Initial diagnostic, prerequisite check, self-evaluation and recommended support pathway.',
                            'visible' => 1
                        ],
                        [
                            'name' => 'Mechanics',
                            'summary' => 'Kinematics, dynamics, momentum, energy and related mathematical skills.',
                            'visible' => 1
                        ],
                        [
                            'name' => 'Materials',
                            'summary' => 'Density, Hooke law, stress, strain, Young modulus and material behaviour.',
                            'visible' => 1
                        ],
                        [
                            'name' => 'Mathematical Skills',
                            'summary' => 'Unit-specific calculations, graphs and data handling.',
                            'visible' => 1
                        ],
                        [
                            'name' => 'Related Practical Work',
                            'summary' => 'Core and suggested practical contexts for Unit 1.',
                            'visible' => 1
                        ],
                        [
                            'name' => 'Practical and Skills Centre',
                            'summary' => 'Practical work, data analysis, uncertainties, graphs, programming or mathematical skills as appropriate.',
                            'visible' => 1
                        ],
                        [
                            'name' => 'Past-Paper Practice',
                            'summary' => 'Topic tests, ExamWizard sets and filtered past-paper quizzes.',
                            'visible' => 1
                        ],
                        [
                            'name' => 'Full Papers and Mock Exams',
                            'summary' => 'Timed papers, mock windows, submissions, delayed mark-scheme release and examiner-report reflection.',
                            'visible' => 1
                        ],
                        [
                            'name' => 'Revision and Intervention',
                            'summary' => 'Knowledge organisers, formula practice, common errors, targeted quizzes and personalised remediation.',
                            'visible' => 1
                        ],
                        [
                            'name' => 'Progress and Reports',
                            'summary' => 'Completion summary, quiz analytics, topic accuracy, teacher feedback and student reflection.',
                            'visible' => 1
                        ],
                        [
                            'name' => '99 Teacher Area',
                            'summary' => 'Hidden moderation notes, answer files, import logs, source register, quality-control checklist and release controls.',
                            'visible' => 0
                        ]
                    ],
                    'bankpaths' => [

                    ],
                    'summary' => 'E.A.T Schools course shell for IAL Physics Unit 1 - Mechanics and Materials. Generated from the approved Pearson Edexcel Moodle architecture.'
                ],
                [
                    'courseid' => 'IAL-PHY-WPH12',
                    'fullname' => 'IAL Physics Unit 2 - Waves and Electricity',
                    'shortname' => 'IAL-PHY-WPH12',
                    'idnumber' => 'PED_IAL_PHY_WPH12',
                    'category' => 'PED-IAL-PHY',
                    'visible' => 1,
                    'sections' => [
                        [
                            'name' => '00 Start Here',
                            'summary' => 'Welcome, course guide, navigation, contact method, live-session link, required materials and diagnostic instructions.',
                            'visible' => 1
                        ],
                        [
                            'name' => '01 Specification and Course Map',
                            'summary' => 'Qualification overview, assessment objectives, specification map, command words, formula or data sheets and course calendar.',
                            'visible' => 1
                        ],
                        [
                            'name' => '02 Baseline Diagnostic',
                            'summary' => 'Initial diagnostic, prerequisite check, self-evaluation and recommended support pathway.',
                            'visible' => 1
                        ],
                        [
                            'name' => 'Waves and Particle Nature of Light',
                            'summary' => 'Wave properties, superposition, optics and particle nature of light.',
                            'visible' => 1
                        ],
                        [
                            'name' => 'Electric Circuits',
                            'summary' => 'Current, potential difference, resistance, resistivity, internal resistance and circuit analysis.',
                            'visible' => 1
                        ],
                        [
                            'name' => 'Mathematical Skills',
                            'summary' => 'Unit-specific calculations, graphs and data handling.',
                            'visible' => 1
                        ],
                        [
                            'name' => 'Related Practical Work',
                            'summary' => 'Core and suggested practical contexts for Unit 2.',
                            'visible' => 1
                        ],
                        [
                            'name' => 'Practical and Skills Centre',
                            'summary' => 'Practical work, data analysis, uncertainties, graphs, programming or mathematical skills as appropriate.',
                            'visible' => 1
                        ],
                        [
                            'name' => 'Past-Paper Practice',
                            'summary' => 'Topic tests, ExamWizard sets and filtered past-paper quizzes.',
                            'visible' => 1
                        ],
                        [
                            'name' => 'Full Papers and Mock Exams',
                            'summary' => 'Timed papers, mock windows, submissions, delayed mark-scheme release and examiner-report reflection.',
                            'visible' => 1
                        ],
                        [
                            'name' => 'Revision and Intervention',
                            'summary' => 'Knowledge organisers, formula practice, common errors, targeted quizzes and personalised remediation.',
                            'visible' => 1
                        ],
                        [
                            'name' => 'Progress and Reports',
                            'summary' => 'Completion summary, quiz analytics, topic accuracy, teacher feedback and student reflection.',
                            'visible' => 1
                        ],
                        [
                            'name' => '99 Teacher Area',
                            'summary' => 'Hidden moderation notes, answer files, import logs, source register, quality-control checklist and release controls.',
                            'visible' => 0
                        ]
                    ],
                    'bankpaths' => [

                    ],
                    'summary' => 'E.A.T Schools course shell for IAL Physics Unit 2 - Waves and Electricity. Generated from the approved Pearson Edexcel Moodle architecture.'
                ],
                [
                    'courseid' => 'IAL-PHY-WPH13',
                    'fullname' => 'IAL Physics Unit 3 - Practical Skills in Physics I',
                    'shortname' => 'IAL-PHY-WPH13',
                    'idnumber' => 'PED_IAL_PHY_WPH13',
                    'category' => 'PED-IAL-PHY',
                    'visible' => 1,
                    'sections' => [
                        [
                            'name' => '00 Start Here',
                            'summary' => 'Welcome, course guide, navigation, contact method, live-session link, required materials and diagnostic instructions.',
                            'visible' => 1
                        ],
                        [
                            'name' => '01 Specification and Course Map',
                            'summary' => 'Qualification overview, assessment objectives, specification map, command words, formula or data sheets and course calendar.',
                            'visible' => 1
                        ],
                        [
                            'name' => '02 Baseline Diagnostic',
                            'summary' => 'Initial diagnostic, prerequisite check, self-evaluation and recommended support pathway.',
                            'visible' => 1
                        ],
                        [
                            'name' => 'Planning',
                            'summary' => 'Variables, methods, apparatus, controls and safety.',
                            'visible' => 1
                        ],
                        [
                            'name' => 'Measurements',
                            'summary' => 'Instrument choice, resolution, repeats and data recording.',
                            'visible' => 1
                        ],
                        [
                            'name' => 'Data Processing',
                            'summary' => 'Calculations, tables and derived quantities.',
                            'visible' => 1
                        ],
                        [
                            'name' => 'Graphs',
                            'summary' => 'Plotting, gradients, intercepts and interpretation.',
                            'visible' => 1
                        ],
                        [
                            'name' => 'Uncertainties',
                            'summary' => 'Absolute, percentage and propagated uncertainty.',
                            'visible' => 1
                        ],
                        [
                            'name' => 'Evaluation',
                            'summary' => 'Limitations, improvements and conclusions.',
                            'visible' => 1
                        ],
                        [
                            'name' => 'Units 1-2 Practical Contexts',
                            'summary' => 'Practical applications from Mechanics, Materials, Waves and Electricity.',
                            'visible' => 1
                        ],
                        [
                            'name' => 'Practical and Skills Centre',
                            'summary' => 'Practical work, data analysis, uncertainties, graphs, programming or mathematical skills as appropriate.',
                            'visible' => 1
                        ],
                        [
                            'name' => 'Past-Paper Practice',
                            'summary' => 'Topic tests, ExamWizard sets and filtered past-paper quizzes.',
                            'visible' => 1
                        ],
                        [
                            'name' => 'Full Papers and Mock Exams',
                            'summary' => 'Timed papers, mock windows, submissions, delayed mark-scheme release and examiner-report reflection.',
                            'visible' => 1
                        ],
                        [
                            'name' => 'Revision and Intervention',
                            'summary' => 'Knowledge organisers, formula practice, common errors, targeted quizzes and personalised remediation.',
                            'visible' => 1
                        ],
                        [
                            'name' => 'Progress and Reports',
                            'summary' => 'Completion summary, quiz analytics, topic accuracy, teacher feedback and student reflection.',
                            'visible' => 1
                        ],
                        [
                            'name' => '99 Teacher Area',
                            'summary' => 'Hidden moderation notes, answer files, import logs, source register, quality-control checklist and release controls.',
                            'visible' => 0
                        ]
                    ],
                    'bankpaths' => [

                    ],
                    'summary' => 'E.A.T Schools course shell for IAL Physics Unit 3 - Practical Skills in Physics I. Generated from the approved Pearson Edexcel Moodle architecture.'
                ],
                [
                    'courseid' => 'IAL-PHY-WPH14',
                    'fullname' => 'IAL Physics Unit 4 - Further Mechanics, Fields and Particles',
                    'shortname' => 'IAL-PHY-WPH14',
                    'idnumber' => 'PED_IAL_PHY_WPH14',
                    'category' => 'PED-IAL-PHY',
                    'visible' => 1,
                    'sections' => [
                        [
                            'name' => '00 Start Here',
                            'summary' => 'Welcome, course guide, navigation, contact method, live-session link, required materials and diagnostic instructions.',
                            'visible' => 1
                        ],
                        [
                            'name' => '01 Specification and Course Map',
                            'summary' => 'Qualification overview, assessment objectives, specification map, command words, formula or data sheets and course calendar.',
                            'visible' => 1
                        ],
                        [
                            'name' => '02 Baseline Diagnostic',
                            'summary' => 'Initial diagnostic, prerequisite check, self-evaluation and recommended support pathway.',
                            'visible' => 1
                        ],
                        [
                            'name' => 'Further Mechanics',
                            'summary' => 'Momentum, circular motion and advanced mechanics.',
                            'visible' => 1
                        ],
                        [
                            'name' => 'Electric Fields',
                            'summary' => 'Field strength, potential, capacitance and related applications.',
                            'visible' => 1
                        ],
                        [
                            'name' => 'Magnetic Fields',
                            'summary' => 'Forces, flux, induction and charged particles.',
                            'visible' => 1
                        ],
                        [
                            'name' => 'Nuclear and Particle Physics',
                            'summary' => 'Nuclear structure, particle interactions and detectors.',
                            'visible' => 1
                        ],
                        [
                            'name' => 'Mathematical Skills',
                            'summary' => 'Unit-specific calculations, graphs and data handling.',
                            'visible' => 1
                        ],
                        [
                            'name' => 'Related Practical Work',
                            'summary' => 'Core and suggested practical contexts for Unit 4.',
                            'visible' => 1
                        ],
                        [
                            'name' => 'Practical and Skills Centre',
                            'summary' => 'Practical work, data analysis, uncertainties, graphs, programming or mathematical skills as appropriate.',
                            'visible' => 1
                        ],
                        [
                            'name' => 'Past-Paper Practice',
                            'summary' => 'Topic tests, ExamWizard sets and filtered past-paper quizzes.',
                            'visible' => 1
                        ],
                        [
                            'name' => 'Full Papers and Mock Exams',
                            'summary' => 'Timed papers, mock windows, submissions, delayed mark-scheme release and examiner-report reflection.',
                            'visible' => 1
                        ],
                        [
                            'name' => 'Revision and Intervention',
                            'summary' => 'Knowledge organisers, formula practice, common errors, targeted quizzes and personalised remediation.',
                            'visible' => 1
                        ],
                        [
                            'name' => 'Progress and Reports',
                            'summary' => 'Completion summary, quiz analytics, topic accuracy, teacher feedback and student reflection.',
                            'visible' => 1
                        ],
                        [
                            'name' => '99 Teacher Area',
                            'summary' => 'Hidden moderation notes, answer files, import logs, source register, quality-control checklist and release controls.',
                            'visible' => 0
                        ]
                    ],
                    'bankpaths' => [

                    ],
                    'summary' => 'E.A.T Schools course shell for IAL Physics Unit 4 - Further Mechanics, Fields and Particles. Generated from the approved Pearson Edexcel Moodle architecture.'
                ],
                [
                    'courseid' => 'IAL-PHY-WPH15',
                    'fullname' => 'IAL Physics Unit 5 - Thermodynamics, Radiation, Oscillations and Cosmology',
                    'shortname' => 'IAL-PHY-WPH15',
                    'idnumber' => 'PED_IAL_PHY_WPH15',
                    'category' => 'PED-IAL-PHY',
                    'visible' => 1,
                    'sections' => [
                        [
                            'name' => '00 Start Here',
                            'summary' => 'Welcome, course guide, navigation, contact method, live-session link, required materials and diagnostic instructions.',
                            'visible' => 1
                        ],
                        [
                            'name' => '01 Specification and Course Map',
                            'summary' => 'Qualification overview, assessment objectives, specification map, command words, formula or data sheets and course calendar.',
                            'visible' => 1
                        ],
                        [
                            'name' => '02 Baseline Diagnostic',
                            'summary' => 'Initial diagnostic, prerequisite check, self-evaluation and recommended support pathway.',
                            'visible' => 1
                        ],
                        [
                            'name' => 'Thermodynamics',
                            'summary' => 'Thermal energy, gases and thermodynamic processes.',
                            'visible' => 1
                        ],
                        [
                            'name' => 'Nuclear Radiation',
                            'summary' => 'Decay, binding energy, radiation interactions and applications.',
                            'visible' => 1
                        ],
                        [
                            'name' => 'Oscillations',
                            'summary' => 'Simple harmonic motion, resonance and damping.',
                            'visible' => 1
                        ],
                        [
                            'name' => 'Astrophysics',
                            'summary' => 'Stellar properties, classification and observation.',
                            'visible' => 1
                        ],
                        [
                            'name' => 'Cosmology',
                            'summary' => 'Expansion, redshift, cosmic evidence and models.',
                            'visible' => 1
                        ],
                        [
                            'name' => 'Mathematical Skills',
                            'summary' => 'Unit-specific calculations, graphs and data handling.',
                            'visible' => 1
                        ],
                        [
                            'name' => 'Related Practical Work',
                            'summary' => 'Core and suggested practical contexts for Unit 5.',
                            'visible' => 1
                        ],
                        [
                            'name' => 'Practical and Skills Centre',
                            'summary' => 'Practical work, data analysis, uncertainties, graphs, programming or mathematical skills as appropriate.',
                            'visible' => 1
                        ],
                        [
                            'name' => 'Past-Paper Practice',
                            'summary' => 'Topic tests, ExamWizard sets and filtered past-paper quizzes.',
                            'visible' => 1
                        ],
                        [
                            'name' => 'Full Papers and Mock Exams',
                            'summary' => 'Timed papers, mock windows, submissions, delayed mark-scheme release and examiner-report reflection.',
                            'visible' => 1
                        ],
                        [
                            'name' => 'Revision and Intervention',
                            'summary' => 'Knowledge organisers, formula practice, common errors, targeted quizzes and personalised remediation.',
                            'visible' => 1
                        ],
                        [
                            'name' => 'Progress and Reports',
                            'summary' => 'Completion summary, quiz analytics, topic accuracy, teacher feedback and student reflection.',
                            'visible' => 1
                        ],
                        [
                            'name' => '99 Teacher Area',
                            'summary' => 'Hidden moderation notes, answer files, import logs, source register, quality-control checklist and release controls.',
                            'visible' => 0
                        ]
                    ],
                    'bankpaths' => [

                    ],
                    'summary' => 'E.A.T Schools course shell for IAL Physics Unit 5 - Thermodynamics, Radiation, Oscillations and Cosmology. Generated from the approved Pearson Edexcel Moodle architecture.'
                ],
                [
                    'courseid' => 'IAL-PHY-WPH16',
                    'fullname' => 'IAL Physics Unit 6 - Practical Skills in Physics II',
                    'shortname' => 'IAL-PHY-WPH16',
                    'idnumber' => 'PED_IAL_PHY_WPH16',
                    'category' => 'PED-IAL-PHY',
                    'visible' => 1,
                    'sections' => [
                        [
                            'name' => '00 Start Here',
                            'summary' => 'Welcome, course guide, navigation, contact method, live-session link, required materials and diagnostic instructions.',
                            'visible' => 1
                        ],
                        [
                            'name' => '01 Specification and Course Map',
                            'summary' => 'Qualification overview, assessment objectives, specification map, command words, formula or data sheets and course calendar.',
                            'visible' => 1
                        ],
                        [
                            'name' => '02 Baseline Diagnostic',
                            'summary' => 'Initial diagnostic, prerequisite check, self-evaluation and recommended support pathway.',
                            'visible' => 1
                        ],
                        [
                            'name' => 'Advanced Planning',
                            'summary' => 'Detailed design, control, safety and feasibility.',
                            'visible' => 1
                        ],
                        [
                            'name' => 'Advanced Data Analysis',
                            'summary' => 'Processing, modelling, graphical and statistical treatment.',
                            'visible' => 1
                        ],
                        [
                            'name' => 'Uncertainties',
                            'summary' => 'Advanced uncertainty treatment and significance.',
                            'visible' => 1
                        ],
                        [
                            'name' => 'Evaluation',
                            'summary' => 'Validity, reliability, limitations and justified improvements.',
                            'visible' => 1
                        ],
                        [
                            'name' => 'IA2 Practical Contexts',
                            'summary' => 'Practical contexts across Further Mechanics, Fields, Particles, Thermodynamics, Radiation, Oscillations and Cosmology.',
                            'visible' => 1
                        ],
                        [
                            'name' => 'Practical and Skills Centre',
                            'summary' => 'Practical work, data analysis, uncertainties, graphs, programming or mathematical skills as appropriate.',
                            'visible' => 1
                        ],
                        [
                            'name' => 'Past-Paper Practice',
                            'summary' => 'Topic tests, ExamWizard sets and filtered past-paper quizzes.',
                            'visible' => 1
                        ],
                        [
                            'name' => 'Full Papers and Mock Exams',
                            'summary' => 'Timed papers, mock windows, submissions, delayed mark-scheme release and examiner-report reflection.',
                            'visible' => 1
                        ],
                        [
                            'name' => 'Revision and Intervention',
                            'summary' => 'Knowledge organisers, formula practice, common errors, targeted quizzes and personalised remediation.',
                            'visible' => 1
                        ],
                        [
                            'name' => 'Progress and Reports',
                            'summary' => 'Completion summary, quiz analytics, topic accuracy, teacher feedback and student reflection.',
                            'visible' => 1
                        ],
                        [
                            'name' => '99 Teacher Area',
                            'summary' => 'Hidden moderation notes, answer files, import logs, source register, quality-control checklist and release controls.',
                            'visible' => 0
                        ]
                    ],
                    'bankpaths' => [

                    ],
                    'summary' => 'E.A.T Schools course shell for IAL Physics Unit 6 - Practical Skills in Physics II. Generated from the approved Pearson Edexcel Moodle architecture.'
                ],
                [
                    'courseid' => 'IAL-PHY-QB',
                    'fullname' => 'IAL Physics - Master Question Bank',
                    'shortname' => 'IAL-PHY-QB',
                    'idnumber' => 'PED_IAL_PHY_QB',
                    'category' => 'PED-ADMIN-QB',
                    'visible' => 0,
                    'sections' => [
                        [
                            'name' => '00 Bank Administration',
                            'summary' => 'Administration and operating rules for IAL Physics.',
                            'visible' => 1
                        ],
                        [
                            'name' => '01 Import Staging',
                            'summary' => 'New XML batches remain here until checked.',
                            'visible' => 1
                        ],
                        [
                            'name' => '02 Review and Moderation',
                            'summary' => 'Scientific, mathematical, classification and rendering review.',
                            'visible' => 1
                        ],
                        [
                            'name' => '03 Approved Question Collections',
                            'summary' => 'Only approved question sets may be used in live quizzes.',
                            'visible' => 1
                        ],
                        [
                            'name' => '04 Retired and Archived Questions',
                            'summary' => 'Superseded or specification-retired content.',
                            'visible' => 1
                        ],
                        [
                            'name' => '05 Import Logs and Quality Control',
                            'summary' => 'Batch logs, duplicate checks, reviewer records and corrections.',
                            'visible' => 1
                        ],
                        [
                            'name' => '06 Backup and Release',
                            'summary' => 'Pre-import backups, release versions and rollback records.',
                            'visible' => 1
                        ],
                        [
                            'name' => '99 Teacher Area',
                            'summary' => 'Hidden bank manager notes and protected source references.',
                            'visible' => 0
                        ]
                    ],
                    'bankpaths' => [
                        [
                            'WPH11',
                            'Mechanics'
                        ],
                        [
                            'WPH11',
                            'Mechanics',
                            'Practice'
                        ],
                        [
                            'WPH11',
                            'Mechanics',
                            'Exam-style'
                        ],
                        [
                            'WPH11',
                            'Mechanics',
                            'Full-paper source questions'
                        ],
                        [
                            'WPH11',
                            'Materials'
                        ],
                        [
                            'WPH11',
                            'Materials',
                            'Practice'
                        ],
                        [
                            'WPH11',
                            'Materials',
                            'Exam-style'
                        ],
                        [
                            'WPH11',
                            'Materials',
                            'Full-paper source questions'
                        ],
                        [
                            'WPH11',
                            'Mathematical Skills'
                        ],
                        [
                            'WPH11',
                            'Mathematical Skills',
                            'Practice'
                        ],
                        [
                            'WPH11',
                            'Mathematical Skills',
                            'Exam-style'
                        ],
                        [
                            'WPH11',
                            'Mathematical Skills',
                            'Full-paper source questions'
                        ],
                        [
                            'WPH11',
                            'Related Practical Work'
                        ],
                        [
                            'WPH11',
                            'Related Practical Work',
                            'Practice'
                        ],
                        [
                            'WPH11',
                            'Related Practical Work',
                            'Exam-style'
                        ],
                        [
                            'WPH11',
                            'Related Practical Work',
                            'Full-paper source questions'
                        ],
                        [
                            'WPH12',
                            'Waves and Particle Nature of Light'
                        ],
                        [
                            'WPH12',
                            'Waves and Particle Nature of Light',
                            'Practice'
                        ],
                        [
                            'WPH12',
                            'Waves and Particle Nature of Light',
                            'Exam-style'
                        ],
                        [
                            'WPH12',
                            'Waves and Particle Nature of Light',
                            'Full-paper source questions'
                        ],
                        [
                            'WPH12',
                            'Electric Circuits'
                        ],
                        [
                            'WPH12',
                            'Electric Circuits',
                            'Practice'
                        ],
                        [
                            'WPH12',
                            'Electric Circuits',
                            'Exam-style'
                        ],
                        [
                            'WPH12',
                            'Electric Circuits',
                            'Full-paper source questions'
                        ],
                        [
                            'WPH12',
                            'Mathematical Skills'
                        ],
                        [
                            'WPH12',
                            'Mathematical Skills',
                            'Practice'
                        ],
                        [
                            'WPH12',
                            'Mathematical Skills',
                            'Exam-style'
                        ],
                        [
                            'WPH12',
                            'Mathematical Skills',
                            'Full-paper source questions'
                        ],
                        [
                            'WPH12',
                            'Related Practical Work'
                        ],
                        [
                            'WPH12',
                            'Related Practical Work',
                            'Practice'
                        ],
                        [
                            'WPH12',
                            'Related Practical Work',
                            'Exam-style'
                        ],
                        [
                            'WPH12',
                            'Related Practical Work',
                            'Full-paper source questions'
                        ],
                        [
                            'WPH13',
                            'Planning'
                        ],
                        [
                            'WPH13',
                            'Planning',
                            'Practice'
                        ],
                        [
                            'WPH13',
                            'Planning',
                            'Exam-style'
                        ],
                        [
                            'WPH13',
                            'Planning',
                            'Full-paper source questions'
                        ],
                        [
                            'WPH13',
                            'Measurements'
                        ],
                        [
                            'WPH13',
                            'Measurements',
                            'Practice'
                        ],
                        [
                            'WPH13',
                            'Measurements',
                            'Exam-style'
                        ],
                        [
                            'WPH13',
                            'Measurements',
                            'Full-paper source questions'
                        ],
                        [
                            'WPH13',
                            'Data Processing'
                        ],
                        [
                            'WPH13',
                            'Data Processing',
                            'Practice'
                        ],
                        [
                            'WPH13',
                            'Data Processing',
                            'Exam-style'
                        ],
                        [
                            'WPH13',
                            'Data Processing',
                            'Full-paper source questions'
                        ],
                        [
                            'WPH13',
                            'Graphs'
                        ],
                        [
                            'WPH13',
                            'Graphs',
                            'Practice'
                        ],
                        [
                            'WPH13',
                            'Graphs',
                            'Exam-style'
                        ],
                        [
                            'WPH13',
                            'Graphs',
                            'Full-paper source questions'
                        ],
                        [
                            'WPH13',
                            'Uncertainties'
                        ],
                        [
                            'WPH13',
                            'Uncertainties',
                            'Practice'
                        ],
                        [
                            'WPH13',
                            'Uncertainties',
                            'Exam-style'
                        ],
                        [
                            'WPH13',
                            'Uncertainties',
                            'Full-paper source questions'
                        ],
                        [
                            'WPH13',
                            'Evaluation'
                        ],
                        [
                            'WPH13',
                            'Evaluation',
                            'Practice'
                        ],
                        [
                            'WPH13',
                            'Evaluation',
                            'Exam-style'
                        ],
                        [
                            'WPH13',
                            'Evaluation',
                            'Full-paper source questions'
                        ],
                        [
                            'WPH13',
                            'Units 1-2 Practical Contexts'
                        ],
                        [
                            'WPH13',
                            'Units 1-2 Practical Contexts',
                            'Practice'
                        ],
                        [
                            'WPH13',
                            'Units 1-2 Practical Contexts',
                            'Exam-style'
                        ],
                        [
                            'WPH13',
                            'Units 1-2 Practical Contexts',
                            'Full-paper source questions'
                        ],
                        [
                            'WPH14',
                            'Further Mechanics'
                        ],
                        [
                            'WPH14',
                            'Further Mechanics',
                            'Practice'
                        ],
                        [
                            'WPH14',
                            'Further Mechanics',
                            'Exam-style'
                        ],
                        [
                            'WPH14',
                            'Further Mechanics',
                            'Full-paper source questions'
                        ],
                        [
                            'WPH14',
                            'Electric Fields'
                        ],
                        [
                            'WPH14',
                            'Electric Fields',
                            'Practice'
                        ],
                        [
                            'WPH14',
                            'Electric Fields',
                            'Exam-style'
                        ],
                        [
                            'WPH14',
                            'Electric Fields',
                            'Full-paper source questions'
                        ],
                        [
                            'WPH14',
                            'Magnetic Fields'
                        ],
                        [
                            'WPH14',
                            'Magnetic Fields',
                            'Practice'
                        ],
                        [
                            'WPH14',
                            'Magnetic Fields',
                            'Exam-style'
                        ],
                        [
                            'WPH14',
                            'Magnetic Fields',
                            'Full-paper source questions'
                        ],
                        [
                            'WPH14',
                            'Nuclear and Particle Physics'
                        ],
                        [
                            'WPH14',
                            'Nuclear and Particle Physics',
                            'Practice'
                        ],
                        [
                            'WPH14',
                            'Nuclear and Particle Physics',
                            'Exam-style'
                        ],
                        [
                            'WPH14',
                            'Nuclear and Particle Physics',
                            'Full-paper source questions'
                        ],
                        [
                            'WPH14',
                            'Mathematical Skills'
                        ],
                        [
                            'WPH14',
                            'Mathematical Skills',
                            'Practice'
                        ],
                        [
                            'WPH14',
                            'Mathematical Skills',
                            'Exam-style'
                        ],
                        [
                            'WPH14',
                            'Mathematical Skills',
                            'Full-paper source questions'
                        ],
                        [
                            'WPH14',
                            'Related Practical Work'
                        ],
                        [
                            'WPH14',
                            'Related Practical Work',
                            'Practice'
                        ],
                        [
                            'WPH14',
                            'Related Practical Work',
                            'Exam-style'
                        ],
                        [
                            'WPH14',
                            'Related Practical Work',
                            'Full-paper source questions'
                        ],
                        [
                            'WPH15',
                            'Thermodynamics'
                        ],
                        [
                            'WPH15',
                            'Thermodynamics',
                            'Practice'
                        ],
                        [
                            'WPH15',
                            'Thermodynamics',
                            'Exam-style'
                        ],
                        [
                            'WPH15',
                            'Thermodynamics',
                            'Full-paper source questions'
                        ],
                        [
                            'WPH15',
                            'Nuclear Radiation'
                        ],
                        [
                            'WPH15',
                            'Nuclear Radiation',
                            'Practice'
                        ],
                        [
                            'WPH15',
                            'Nuclear Radiation',
                            'Exam-style'
                        ],
                        [
                            'WPH15',
                            'Nuclear Radiation',
                            'Full-paper source questions'
                        ],
                        [
                            'WPH15',
                            'Oscillations'
                        ],
                        [
                            'WPH15',
                            'Oscillations',
                            'Practice'
                        ],
                        [
                            'WPH15',
                            'Oscillations',
                            'Exam-style'
                        ],
                        [
                            'WPH15',
                            'Oscillations',
                            'Full-paper source questions'
                        ],
                        [
                            'WPH15',
                            'Astrophysics'
                        ],
                        [
                            'WPH15',
                            'Astrophysics',
                            'Practice'
                        ],
                        [
                            'WPH15',
                            'Astrophysics',
                            'Exam-style'
                        ],
                        [
                            'WPH15',
                            'Astrophysics',
                            'Full-paper source questions'
                        ],
                        [
                            'WPH15',
                            'Cosmology'
                        ],
                        [
                            'WPH15',
                            'Cosmology',
                            'Practice'
                        ],
                        [
                            'WPH15',
                            'Cosmology',
                            'Exam-style'
                        ],
                        [
                            'WPH15',
                            'Cosmology',
                            'Full-paper source questions'
                        ],
                        [
                            'WPH15',
                            'Mathematical Skills'
                        ],
                        [
                            'WPH15',
                            'Mathematical Skills',
                            'Practice'
                        ],
                        [
                            'WPH15',
                            'Mathematical Skills',
                            'Exam-style'
                        ],
                        [
                            'WPH15',
                            'Mathematical Skills',
                            'Full-paper source questions'
                        ],
                        [
                            'WPH15',
                            'Related Practical Work'
                        ],
                        [
                            'WPH15',
                            'Related Practical Work',
                            'Practice'
                        ],
                        [
                            'WPH15',
                            'Related Practical Work',
                            'Exam-style'
                        ],
                        [
                            'WPH15',
                            'Related Practical Work',
                            'Full-paper source questions'
                        ],
                        [
                            'WPH16',
                            'Advanced Planning'
                        ],
                        [
                            'WPH16',
                            'Advanced Planning',
                            'Practice'
                        ],
                        [
                            'WPH16',
                            'Advanced Planning',
                            'Exam-style'
                        ],
                        [
                            'WPH16',
                            'Advanced Planning',
                            'Full-paper source questions'
                        ],
                        [
                            'WPH16',
                            'Advanced Data Analysis'
                        ],
                        [
                            'WPH16',
                            'Advanced Data Analysis',
                            'Practice'
                        ],
                        [
                            'WPH16',
                            'Advanced Data Analysis',
                            'Exam-style'
                        ],
                        [
                            'WPH16',
                            'Advanced Data Analysis',
                            'Full-paper source questions'
                        ],
                        [
                            'WPH16',
                            'Uncertainties'
                        ],
                        [
                            'WPH16',
                            'Uncertainties',
                            'Practice'
                        ],
                        [
                            'WPH16',
                            'Uncertainties',
                            'Exam-style'
                        ],
                        [
                            'WPH16',
                            'Uncertainties',
                            'Full-paper source questions'
                        ],
                        [
                            'WPH16',
                            'Evaluation'
                        ],
                        [
                            'WPH16',
                            'Evaluation',
                            'Practice'
                        ],
                        [
                            'WPH16',
                            'Evaluation',
                            'Exam-style'
                        ],
                        [
                            'WPH16',
                            'Evaluation',
                            'Full-paper source questions'
                        ],
                        [
                            'WPH16',
                            'IA2 Practical Contexts'
                        ],
                        [
                            'WPH16',
                            'IA2 Practical Contexts',
                            'Practice'
                        ],
                        [
                            'WPH16',
                            'IA2 Practical Contexts',
                            'Exam-style'
                        ],
                        [
                            'WPH16',
                            'IA2 Practical Contexts',
                            'Full-paper source questions'
                        ]
                    ],
                    'summary' => 'E.A.T Schools course shell for IAL Physics - Master Question Bank. Generated from the approved Pearson Edexcel Moodle architecture.'
                ],
                [
                    'courseid' => 'IAL-MAT-HUB',
                    'fullname' => 'IAL Mathematics Programme and Pathway Hub',
                    'shortname' => 'IAL-MAT-HUB',
                    'idnumber' => 'PED_IAL_MAT_HUB',
                    'category' => 'PED-IAL-MAT',
                    'visible' => 1,
                    'sections' => [
                        [
                            'name' => '00 Start Here',
                            'summary' => 'Welcome and orientation for the IAL Mathematics programme.',
                            'visible' => 1
                        ],
                        [
                            'name' => '01 Qualification Pathway and Entry Requirements',
                            'summary' => 'Pathway selection, prerequisites, unit combinations and progression guidance.',
                            'visible' => 1
                        ],
                        [
                            'name' => '02 Calendar and Exam Series',
                            'summary' => 'Teaching calendar, January/June/October availability where applicable, deadlines and live-session schedule.',
                            'visible' => 1
                        ],
                        [
                            'name' => '03 Unit Selection and Progress',
                            'summary' => 'Links to unit courses, completion overview and next recommended unit.',
                            'visible' => 1
                        ],
                        [
                            'name' => '04 Live Sessions and Support',
                            'summary' => 'Persistent live-session links, office hours, support clinic and contact method.',
                            'visible' => 1
                        ],
                        [
                            'name' => '05 Overall Reports',
                            'summary' => 'Programme-level progress, mock trend and reflection.',
                            'visible' => 1
                        ],
                        [
                            'name' => '99 Teacher Area',
                            'summary' => 'Hidden administration, moderation, pathway notes and reporting controls.',
                            'visible' => 0
                        ]
                    ],
                    'bankpaths' => [

                    ],
                    'summary' => 'E.A.T Schools course shell for IAL Mathematics Programme and Pathway Hub. Generated from the approved Pearson Edexcel Moodle architecture.'
                ],
                [
                    'courseid' => 'IAL-MAT-WMA11',
                    'fullname' => 'P1 - Pure Mathematics 1',
                    'shortname' => 'IAL-MAT-WMA11',
                    'idnumber' => 'PED_IAL_MAT_WMA11',
                    'category' => 'PED-IAL-MAT',
                    'visible' => 1,
                    'sections' => [
                        [
                            'name' => '00 Start Here',
                            'summary' => 'Welcome, course guide, navigation, contact method, live-session link, required materials and diagnostic instructions.',
                            'visible' => 1
                        ],
                        [
                            'name' => '01 Specification and Course Map',
                            'summary' => 'Qualification overview, assessment objectives, specification map, command words, formula or data sheets and course calendar.',
                            'visible' => 1
                        ],
                        [
                            'name' => '02 Baseline Diagnostic',
                            'summary' => 'Initial diagnostic, prerequisite check, self-evaluation and recommended support pathway.',
                            'visible' => 1
                        ],
                        [
                            'name' => 'Algebra and Functions',
                            'summary' => 'Algebra and Functions specification content, skills, worked examples and exam practice.',
                            'visible' => 1
                        ],
                        [
                            'name' => 'Coordinate Geometry',
                            'summary' => 'Coordinate Geometry specification content, skills, worked examples and exam practice.',
                            'visible' => 1
                        ],
                        [
                            'name' => 'Trigonometry',
                            'summary' => 'Trigonometry specification content, skills, worked examples and exam practice.',
                            'visible' => 1
                        ],
                        [
                            'name' => 'Differentiation',
                            'summary' => 'Differentiation specification content, skills, worked examples and exam practice.',
                            'visible' => 1
                        ],
                        [
                            'name' => 'Integration',
                            'summary' => 'Integration specification content, skills, worked examples and exam practice.',
                            'visible' => 1
                        ],
                        [
                            'name' => 'Practical and Skills Centre',
                            'summary' => 'Practical work, data analysis, uncertainties, graphs, programming or mathematical skills as appropriate.',
                            'visible' => 1
                        ],
                        [
                            'name' => 'Past-Paper Practice',
                            'summary' => 'Topic tests, ExamWizard sets and filtered past-paper quizzes.',
                            'visible' => 1
                        ],
                        [
                            'name' => 'Full Papers and Mock Exams',
                            'summary' => 'Timed papers, mock windows, submissions, delayed mark-scheme release and examiner-report reflection.',
                            'visible' => 1
                        ],
                        [
                            'name' => 'Revision and Intervention',
                            'summary' => 'Knowledge organisers, formula practice, common errors, targeted quizzes and personalised remediation.',
                            'visible' => 1
                        ],
                        [
                            'name' => 'Progress and Reports',
                            'summary' => 'Completion summary, quiz analytics, topic accuracy, teacher feedback and student reflection.',
                            'visible' => 1
                        ],
                        [
                            'name' => '99 Teacher Area',
                            'summary' => 'Hidden moderation notes, answer files, import logs, source register, quality-control checklist and release controls.',
                            'visible' => 0
                        ]
                    ],
                    'bankpaths' => [

                    ],
                    'summary' => 'E.A.T Schools course shell for P1 - Pure Mathematics 1. Generated from the approved Pearson Edexcel Moodle architecture.'
                ],
                [
                    'courseid' => 'IAL-MAT-WMA12',
                    'fullname' => 'P2 - Pure Mathematics 2',
                    'shortname' => 'IAL-MAT-WMA12',
                    'idnumber' => 'PED_IAL_MAT_WMA12',
                    'category' => 'PED-IAL-MAT',
                    'visible' => 1,
                    'sections' => [
                        [
                            'name' => '00 Start Here',
                            'summary' => 'Welcome, course guide, navigation, contact method, live-session link, required materials and diagnostic instructions.',
                            'visible' => 1
                        ],
                        [
                            'name' => '01 Specification and Course Map',
                            'summary' => 'Qualification overview, assessment objectives, specification map, command words, formula or data sheets and course calendar.',
                            'visible' => 1
                        ],
                        [
                            'name' => '02 Baseline Diagnostic',
                            'summary' => 'Initial diagnostic, prerequisite check, self-evaluation and recommended support pathway.',
                            'visible' => 1
                        ],
                        [
                            'name' => 'Proof',
                            'summary' => 'Proof specification content, skills, worked examples and exam practice.',
                            'visible' => 1
                        ],
                        [
                            'name' => 'Algebra and Functions',
                            'summary' => 'Algebra and Functions specification content, skills, worked examples and exam practice.',
                            'visible' => 1
                        ],
                        [
                            'name' => 'Coordinate Geometry',
                            'summary' => 'Coordinate Geometry specification content, skills, worked examples and exam practice.',
                            'visible' => 1
                        ],
                        [
                            'name' => 'Sequences and Series',
                            'summary' => 'Sequences and Series specification content, skills, worked examples and exam practice.',
                            'visible' => 1
                        ],
                        [
                            'name' => 'Exponentials and Logarithms',
                            'summary' => 'Exponentials and Logarithms specification content, skills, worked examples and exam practice.',
                            'visible' => 1
                        ],
                        [
                            'name' => 'Trigonometry',
                            'summary' => 'Trigonometry specification content, skills, worked examples and exam practice.',
                            'visible' => 1
                        ],
                        [
                            'name' => 'Differentiation',
                            'summary' => 'Differentiation specification content, skills, worked examples and exam practice.',
                            'visible' => 1
                        ],
                        [
                            'name' => 'Integration',
                            'summary' => 'Integration specification content, skills, worked examples and exam practice.',
                            'visible' => 1
                        ],
                        [
                            'name' => 'Practical and Skills Centre',
                            'summary' => 'Practical work, data analysis, uncertainties, graphs, programming or mathematical skills as appropriate.',
                            'visible' => 1
                        ],
                        [
                            'name' => 'Past-Paper Practice',
                            'summary' => 'Topic tests, ExamWizard sets and filtered past-paper quizzes.',
                            'visible' => 1
                        ],
                        [
                            'name' => 'Full Papers and Mock Exams',
                            'summary' => 'Timed papers, mock windows, submissions, delayed mark-scheme release and examiner-report reflection.',
                            'visible' => 1
                        ],
                        [
                            'name' => 'Revision and Intervention',
                            'summary' => 'Knowledge organisers, formula practice, common errors, targeted quizzes and personalised remediation.',
                            'visible' => 1
                        ],
                        [
                            'name' => 'Progress and Reports',
                            'summary' => 'Completion summary, quiz analytics, topic accuracy, teacher feedback and student reflection.',
                            'visible' => 1
                        ],
                        [
                            'name' => '99 Teacher Area',
                            'summary' => 'Hidden moderation notes, answer files, import logs, source register, quality-control checklist and release controls.',
                            'visible' => 0
                        ]
                    ],
                    'bankpaths' => [

                    ],
                    'summary' => 'E.A.T Schools course shell for P2 - Pure Mathematics 2. Generated from the approved Pearson Edexcel Moodle architecture.'
                ],
                [
                    'courseid' => 'IAL-MAT-WMA13',
                    'fullname' => 'P3 - Pure Mathematics 3',
                    'shortname' => 'IAL-MAT-WMA13',
                    'idnumber' => 'PED_IAL_MAT_WMA13',
                    'category' => 'PED-IAL-MAT',
                    'visible' => 1,
                    'sections' => [
                        [
                            'name' => '00 Start Here',
                            'summary' => 'Welcome, course guide, navigation, contact method, live-session link, required materials and diagnostic instructions.',
                            'visible' => 1
                        ],
                        [
                            'name' => '01 Specification and Course Map',
                            'summary' => 'Qualification overview, assessment objectives, specification map, command words, formula or data sheets and course calendar.',
                            'visible' => 1
                        ],
                        [
                            'name' => '02 Baseline Diagnostic',
                            'summary' => 'Initial diagnostic, prerequisite check, self-evaluation and recommended support pathway.',
                            'visible' => 1
                        ],
                        [
                            'name' => 'Algebra and Functions',
                            'summary' => 'Algebra and Functions specification content, skills, worked examples and exam practice.',
                            'visible' => 1
                        ],
                        [
                            'name' => 'Trigonometry',
                            'summary' => 'Trigonometry specification content, skills, worked examples and exam practice.',
                            'visible' => 1
                        ],
                        [
                            'name' => 'Exponentials and Logarithms',
                            'summary' => 'Exponentials and Logarithms specification content, skills, worked examples and exam practice.',
                            'visible' => 1
                        ],
                        [
                            'name' => 'Differentiation',
                            'summary' => 'Differentiation specification content, skills, worked examples and exam practice.',
                            'visible' => 1
                        ],
                        [
                            'name' => 'Integration',
                            'summary' => 'Integration specification content, skills, worked examples and exam practice.',
                            'visible' => 1
                        ],
                        [
                            'name' => 'Numerical Methods',
                            'summary' => 'Numerical Methods specification content, skills, worked examples and exam practice.',
                            'visible' => 1
                        ],
                        [
                            'name' => 'Practical and Skills Centre',
                            'summary' => 'Practical work, data analysis, uncertainties, graphs, programming or mathematical skills as appropriate.',
                            'visible' => 1
                        ],
                        [
                            'name' => 'Past-Paper Practice',
                            'summary' => 'Topic tests, ExamWizard sets and filtered past-paper quizzes.',
                            'visible' => 1
                        ],
                        [
                            'name' => 'Full Papers and Mock Exams',
                            'summary' => 'Timed papers, mock windows, submissions, delayed mark-scheme release and examiner-report reflection.',
                            'visible' => 1
                        ],
                        [
                            'name' => 'Revision and Intervention',
                            'summary' => 'Knowledge organisers, formula practice, common errors, targeted quizzes and personalised remediation.',
                            'visible' => 1
                        ],
                        [
                            'name' => 'Progress and Reports',
                            'summary' => 'Completion summary, quiz analytics, topic accuracy, teacher feedback and student reflection.',
                            'visible' => 1
                        ],
                        [
                            'name' => '99 Teacher Area',
                            'summary' => 'Hidden moderation notes, answer files, import logs, source register, quality-control checklist and release controls.',
                            'visible' => 0
                        ]
                    ],
                    'bankpaths' => [

                    ],
                    'summary' => 'E.A.T Schools course shell for P3 - Pure Mathematics 3. Generated from the approved Pearson Edexcel Moodle architecture.'
                ],
                [
                    'courseid' => 'IAL-MAT-WMA14',
                    'fullname' => 'P4 - Pure Mathematics 4',
                    'shortname' => 'IAL-MAT-WMA14',
                    'idnumber' => 'PED_IAL_MAT_WMA14',
                    'category' => 'PED-IAL-MAT',
                    'visible' => 1,
                    'sections' => [
                        [
                            'name' => '00 Start Here',
                            'summary' => 'Welcome, course guide, navigation, contact method, live-session link, required materials and diagnostic instructions.',
                            'visible' => 1
                        ],
                        [
                            'name' => '01 Specification and Course Map',
                            'summary' => 'Qualification overview, assessment objectives, specification map, command words, formula or data sheets and course calendar.',
                            'visible' => 1
                        ],
                        [
                            'name' => '02 Baseline Diagnostic',
                            'summary' => 'Initial diagnostic, prerequisite check, self-evaluation and recommended support pathway.',
                            'visible' => 1
                        ],
                        [
                            'name' => 'Proof',
                            'summary' => 'Proof specification content, skills, worked examples and exam practice.',
                            'visible' => 1
                        ],
                        [
                            'name' => 'Algebra and Functions',
                            'summary' => 'Algebra and Functions specification content, skills, worked examples and exam practice.',
                            'visible' => 1
                        ],
                        [
                            'name' => 'Coordinate Geometry',
                            'summary' => 'Coordinate Geometry specification content, skills, worked examples and exam practice.',
                            'visible' => 1
                        ],
                        [
                            'name' => 'Binomial Expansion',
                            'summary' => 'Binomial Expansion specification content, skills, worked examples and exam practice.',
                            'visible' => 1
                        ],
                        [
                            'name' => 'Differentiation',
                            'summary' => 'Differentiation specification content, skills, worked examples and exam practice.',
                            'visible' => 1
                        ],
                        [
                            'name' => 'Integration',
                            'summary' => 'Integration specification content, skills, worked examples and exam practice.',
                            'visible' => 1
                        ],
                        [
                            'name' => 'Vectors',
                            'summary' => 'Vectors specification content, skills, worked examples and exam practice.',
                            'visible' => 1
                        ],
                        [
                            'name' => 'Practical and Skills Centre',
                            'summary' => 'Practical work, data analysis, uncertainties, graphs, programming or mathematical skills as appropriate.',
                            'visible' => 1
                        ],
                        [
                            'name' => 'Past-Paper Practice',
                            'summary' => 'Topic tests, ExamWizard sets and filtered past-paper quizzes.',
                            'visible' => 1
                        ],
                        [
                            'name' => 'Full Papers and Mock Exams',
                            'summary' => 'Timed papers, mock windows, submissions, delayed mark-scheme release and examiner-report reflection.',
                            'visible' => 1
                        ],
                        [
                            'name' => 'Revision and Intervention',
                            'summary' => 'Knowledge organisers, formula practice, common errors, targeted quizzes and personalised remediation.',
                            'visible' => 1
                        ],
                        [
                            'name' => 'Progress and Reports',
                            'summary' => 'Completion summary, quiz analytics, topic accuracy, teacher feedback and student reflection.',
                            'visible' => 1
                        ],
                        [
                            'name' => '99 Teacher Area',
                            'summary' => 'Hidden moderation notes, answer files, import logs, source register, quality-control checklist and release controls.',
                            'visible' => 0
                        ]
                    ],
                    'bankpaths' => [

                    ],
                    'summary' => 'E.A.T Schools course shell for P4 - Pure Mathematics 4. Generated from the approved Pearson Edexcel Moodle architecture.'
                ],
                [
                    'courseid' => 'IAL-MAT-WFM01',
                    'fullname' => 'FP1 - Further Pure Mathematics 1',
                    'shortname' => 'IAL-MAT-WFM01',
                    'idnumber' => 'PED_IAL_MAT_WFM01',
                    'category' => 'PED-IAL-MAT',
                    'visible' => 1,
                    'sections' => [
                        [
                            'name' => '00 Start Here',
                            'summary' => 'Welcome, course guide, navigation, contact method, live-session link, required materials and diagnostic instructions.',
                            'visible' => 1
                        ],
                        [
                            'name' => '01 Specification and Course Map',
                            'summary' => 'Qualification overview, assessment objectives, specification map, command words, formula or data sheets and course calendar.',
                            'visible' => 1
                        ],
                        [
                            'name' => '02 Baseline Diagnostic',
                            'summary' => 'Initial diagnostic, prerequisite check, self-evaluation and recommended support pathway.',
                            'visible' => 1
                        ],
                        [
                            'name' => 'Complex Numbers',
                            'summary' => 'Complex Numbers specification content, skills, worked examples and exam practice.',
                            'visible' => 1
                        ],
                        [
                            'name' => 'Roots of Quadratics',
                            'summary' => 'Roots of Quadratics specification content, skills, worked examples and exam practice.',
                            'visible' => 1
                        ],
                        [
                            'name' => 'Numerical Solutions',
                            'summary' => 'Numerical Solutions specification content, skills, worked examples and exam practice.',
                            'visible' => 1
                        ],
                        [
                            'name' => 'Coordinate Systems',
                            'summary' => 'Coordinate Systems specification content, skills, worked examples and exam practice.',
                            'visible' => 1
                        ],
                        [
                            'name' => 'Matrices',
                            'summary' => 'Matrices specification content, skills, worked examples and exam practice.',
                            'visible' => 1
                        ],
                        [
                            'name' => 'Transformations',
                            'summary' => 'Transformations specification content, skills, worked examples and exam practice.',
                            'visible' => 1
                        ],
                        [
                            'name' => 'Series',
                            'summary' => 'Series specification content, skills, worked examples and exam practice.',
                            'visible' => 1
                        ],
                        [
                            'name' => 'Proof',
                            'summary' => 'Proof specification content, skills, worked examples and exam practice.',
                            'visible' => 1
                        ],
                        [
                            'name' => 'Practical and Skills Centre',
                            'summary' => 'Practical work, data analysis, uncertainties, graphs, programming or mathematical skills as appropriate.',
                            'visible' => 1
                        ],
                        [
                            'name' => 'Past-Paper Practice',
                            'summary' => 'Topic tests, ExamWizard sets and filtered past-paper quizzes.',
                            'visible' => 1
                        ],
                        [
                            'name' => 'Full Papers and Mock Exams',
                            'summary' => 'Timed papers, mock windows, submissions, delayed mark-scheme release and examiner-report reflection.',
                            'visible' => 1
                        ],
                        [
                            'name' => 'Revision and Intervention',
                            'summary' => 'Knowledge organisers, formula practice, common errors, targeted quizzes and personalised remediation.',
                            'visible' => 1
                        ],
                        [
                            'name' => 'Progress and Reports',
                            'summary' => 'Completion summary, quiz analytics, topic accuracy, teacher feedback and student reflection.',
                            'visible' => 1
                        ],
                        [
                            'name' => '99 Teacher Area',
                            'summary' => 'Hidden moderation notes, answer files, import logs, source register, quality-control checklist and release controls.',
                            'visible' => 0
                        ]
                    ],
                    'bankpaths' => [

                    ],
                    'summary' => 'E.A.T Schools course shell for FP1 - Further Pure Mathematics 1. Generated from the approved Pearson Edexcel Moodle architecture.'
                ],
                [
                    'courseid' => 'IAL-MAT-WFM02',
                    'fullname' => 'FP2 - Further Pure Mathematics 2',
                    'shortname' => 'IAL-MAT-WFM02',
                    'idnumber' => 'PED_IAL_MAT_WFM02',
                    'category' => 'PED-IAL-MAT',
                    'visible' => 1,
                    'sections' => [
                        [
                            'name' => '00 Start Here',
                            'summary' => 'Welcome, course guide, navigation, contact method, live-session link, required materials and diagnostic instructions.',
                            'visible' => 1
                        ],
                        [
                            'name' => '01 Specification and Course Map',
                            'summary' => 'Qualification overview, assessment objectives, specification map, command words, formula or data sheets and course calendar.',
                            'visible' => 1
                        ],
                        [
                            'name' => '02 Baseline Diagnostic',
                            'summary' => 'Initial diagnostic, prerequisite check, self-evaluation and recommended support pathway.',
                            'visible' => 1
                        ],
                        [
                            'name' => 'Inequalities',
                            'summary' => 'Inequalities specification content, skills, worked examples and exam practice.',
                            'visible' => 1
                        ],
                        [
                            'name' => 'Series',
                            'summary' => 'Series specification content, skills, worked examples and exam practice.',
                            'visible' => 1
                        ],
                        [
                            'name' => 'Further Complex Numbers',
                            'summary' => 'Further Complex Numbers specification content, skills, worked examples and exam practice.',
                            'visible' => 1
                        ],
                        [
                            'name' => 'Differential Equations',
                            'summary' => 'Differential Equations specification content, skills, worked examples and exam practice.',
                            'visible' => 1
                        ],
                        [
                            'name' => 'Maclaurin and Taylor Series',
                            'summary' => 'Maclaurin and Taylor Series specification content, skills, worked examples and exam practice.',
                            'visible' => 1
                        ],
                        [
                            'name' => 'Polar Coordinates',
                            'summary' => 'Polar Coordinates specification content, skills, worked examples and exam practice.',
                            'visible' => 1
                        ],
                        [
                            'name' => 'Practical and Skills Centre',
                            'summary' => 'Practical work, data analysis, uncertainties, graphs, programming or mathematical skills as appropriate.',
                            'visible' => 1
                        ],
                        [
                            'name' => 'Past-Paper Practice',
                            'summary' => 'Topic tests, ExamWizard sets and filtered past-paper quizzes.',
                            'visible' => 1
                        ],
                        [
                            'name' => 'Full Papers and Mock Exams',
                            'summary' => 'Timed papers, mock windows, submissions, delayed mark-scheme release and examiner-report reflection.',
                            'visible' => 1
                        ],
                        [
                            'name' => 'Revision and Intervention',
                            'summary' => 'Knowledge organisers, formula practice, common errors, targeted quizzes and personalised remediation.',
                            'visible' => 1
                        ],
                        [
                            'name' => 'Progress and Reports',
                            'summary' => 'Completion summary, quiz analytics, topic accuracy, teacher feedback and student reflection.',
                            'visible' => 1
                        ],
                        [
                            'name' => '99 Teacher Area',
                            'summary' => 'Hidden moderation notes, answer files, import logs, source register, quality-control checklist and release controls.',
                            'visible' => 0
                        ]
                    ],
                    'bankpaths' => [

                    ],
                    'summary' => 'E.A.T Schools course shell for FP2 - Further Pure Mathematics 2. Generated from the approved Pearson Edexcel Moodle architecture.'
                ],
                [
                    'courseid' => 'IAL-MAT-WFM03',
                    'fullname' => 'FP3 - Further Pure Mathematics 3',
                    'shortname' => 'IAL-MAT-WFM03',
                    'idnumber' => 'PED_IAL_MAT_WFM03',
                    'category' => 'PED-IAL-MAT',
                    'visible' => 1,
                    'sections' => [
                        [
                            'name' => '00 Start Here',
                            'summary' => 'Welcome, course guide, navigation, contact method, live-session link, required materials and diagnostic instructions.',
                            'visible' => 1
                        ],
                        [
                            'name' => '01 Specification and Course Map',
                            'summary' => 'Qualification overview, assessment objectives, specification map, command words, formula or data sheets and course calendar.',
                            'visible' => 1
                        ],
                        [
                            'name' => '02 Baseline Diagnostic',
                            'summary' => 'Initial diagnostic, prerequisite check, self-evaluation and recommended support pathway.',
                            'visible' => 1
                        ],
                        [
                            'name' => 'Hyperbolic Functions',
                            'summary' => 'Hyperbolic Functions specification content, skills, worked examples and exam practice.',
                            'visible' => 1
                        ],
                        [
                            'name' => 'Further Coordinate Systems',
                            'summary' => 'Further Coordinate Systems specification content, skills, worked examples and exam practice.',
                            'visible' => 1
                        ],
                        [
                            'name' => 'Differentiation',
                            'summary' => 'Differentiation specification content, skills, worked examples and exam practice.',
                            'visible' => 1
                        ],
                        [
                            'name' => 'Integration',
                            'summary' => 'Integration specification content, skills, worked examples and exam practice.',
                            'visible' => 1
                        ],
                        [
                            'name' => 'Vectors',
                            'summary' => 'Vectors specification content, skills, worked examples and exam practice.',
                            'visible' => 1
                        ],
                        [
                            'name' => 'Further Matrix Algebra',
                            'summary' => 'Further Matrix Algebra specification content, skills, worked examples and exam practice.',
                            'visible' => 1
                        ],
                        [
                            'name' => 'Practical and Skills Centre',
                            'summary' => 'Practical work, data analysis, uncertainties, graphs, programming or mathematical skills as appropriate.',
                            'visible' => 1
                        ],
                        [
                            'name' => 'Past-Paper Practice',
                            'summary' => 'Topic tests, ExamWizard sets and filtered past-paper quizzes.',
                            'visible' => 1
                        ],
                        [
                            'name' => 'Full Papers and Mock Exams',
                            'summary' => 'Timed papers, mock windows, submissions, delayed mark-scheme release and examiner-report reflection.',
                            'visible' => 1
                        ],
                        [
                            'name' => 'Revision and Intervention',
                            'summary' => 'Knowledge organisers, formula practice, common errors, targeted quizzes and personalised remediation.',
                            'visible' => 1
                        ],
                        [
                            'name' => 'Progress and Reports',
                            'summary' => 'Completion summary, quiz analytics, topic accuracy, teacher feedback and student reflection.',
                            'visible' => 1
                        ],
                        [
                            'name' => '99 Teacher Area',
                            'summary' => 'Hidden moderation notes, answer files, import logs, source register, quality-control checklist and release controls.',
                            'visible' => 0
                        ]
                    ],
                    'bankpaths' => [

                    ],
                    'summary' => 'E.A.T Schools course shell for FP3 - Further Pure Mathematics 3. Generated from the approved Pearson Edexcel Moodle architecture.'
                ],
                [
                    'courseid' => 'IAL-MAT-WME01',
                    'fullname' => 'M1 - Mechanics 1',
                    'shortname' => 'IAL-MAT-WME01',
                    'idnumber' => 'PED_IAL_MAT_WME01',
                    'category' => 'PED-IAL-MAT',
                    'visible' => 1,
                    'sections' => [
                        [
                            'name' => '00 Start Here',
                            'summary' => 'Welcome, course guide, navigation, contact method, live-session link, required materials and diagnostic instructions.',
                            'visible' => 1
                        ],
                        [
                            'name' => '01 Specification and Course Map',
                            'summary' => 'Qualification overview, assessment objectives, specification map, command words, formula or data sheets and course calendar.',
                            'visible' => 1
                        ],
                        [
                            'name' => '02 Baseline Diagnostic',
                            'summary' => 'Initial diagnostic, prerequisite check, self-evaluation and recommended support pathway.',
                            'visible' => 1
                        ],
                        [
                            'name' => 'Mathematical Models',
                            'summary' => 'Mathematical Models specification content, skills, worked examples and exam practice.',
                            'visible' => 1
                        ],
                        [
                            'name' => 'Vectors',
                            'summary' => 'Vectors specification content, skills, worked examples and exam practice.',
                            'visible' => 1
                        ],
                        [
                            'name' => 'Straight-line Kinematics and Dynamics',
                            'summary' => 'Straight-line Kinematics and Dynamics specification content, skills, worked examples and exam practice.',
                            'visible' => 1
                        ],
                        [
                            'name' => 'Statics',
                            'summary' => 'Statics specification content, skills, worked examples and exam practice.',
                            'visible' => 1
                        ],
                        [
                            'name' => 'Moments',
                            'summary' => 'Moments specification content, skills, worked examples and exam practice.',
                            'visible' => 1
                        ],
                        [
                            'name' => 'Practical and Skills Centre',
                            'summary' => 'Practical work, data analysis, uncertainties, graphs, programming or mathematical skills as appropriate.',
                            'visible' => 1
                        ],
                        [
                            'name' => 'Past-Paper Practice',
                            'summary' => 'Topic tests, ExamWizard sets and filtered past-paper quizzes.',
                            'visible' => 1
                        ],
                        [
                            'name' => 'Full Papers and Mock Exams',
                            'summary' => 'Timed papers, mock windows, submissions, delayed mark-scheme release and examiner-report reflection.',
                            'visible' => 1
                        ],
                        [
                            'name' => 'Revision and Intervention',
                            'summary' => 'Knowledge organisers, formula practice, common errors, targeted quizzes and personalised remediation.',
                            'visible' => 1
                        ],
                        [
                            'name' => 'Progress and Reports',
                            'summary' => 'Completion summary, quiz analytics, topic accuracy, teacher feedback and student reflection.',
                            'visible' => 1
                        ],
                        [
                            'name' => '99 Teacher Area',
                            'summary' => 'Hidden moderation notes, answer files, import logs, source register, quality-control checklist and release controls.',
                            'visible' => 0
                        ]
                    ],
                    'bankpaths' => [

                    ],
                    'summary' => 'E.A.T Schools course shell for M1 - Mechanics 1. Generated from the approved Pearson Edexcel Moodle architecture.'
                ],
                [
                    'courseid' => 'IAL-MAT-WME02',
                    'fullname' => 'M2 - Mechanics 2',
                    'shortname' => 'IAL-MAT-WME02',
                    'idnumber' => 'PED_IAL_MAT_WME02',
                    'category' => 'PED-IAL-MAT',
                    'visible' => 1,
                    'sections' => [
                        [
                            'name' => '00 Start Here',
                            'summary' => 'Welcome, course guide, navigation, contact method, live-session link, required materials and diagnostic instructions.',
                            'visible' => 1
                        ],
                        [
                            'name' => '01 Specification and Course Map',
                            'summary' => 'Qualification overview, assessment objectives, specification map, command words, formula or data sheets and course calendar.',
                            'visible' => 1
                        ],
                        [
                            'name' => '02 Baseline Diagnostic',
                            'summary' => 'Initial diagnostic, prerequisite check, self-evaluation and recommended support pathway.',
                            'visible' => 1
                        ],
                        [
                            'name' => 'Kinematics',
                            'summary' => 'Kinematics specification content, skills, worked examples and exam practice.',
                            'visible' => 1
                        ],
                        [
                            'name' => 'Centres of Mass',
                            'summary' => 'Centres of Mass specification content, skills, worked examples and exam practice.',
                            'visible' => 1
                        ],
                        [
                            'name' => 'Work and Energy',
                            'summary' => 'Work and Energy specification content, skills, worked examples and exam practice.',
                            'visible' => 1
                        ],
                        [
                            'name' => 'Collisions',
                            'summary' => 'Collisions specification content, skills, worked examples and exam practice.',
                            'visible' => 1
                        ],
                        [
                            'name' => 'Statics of Rigid Bodies',
                            'summary' => 'Statics of Rigid Bodies specification content, skills, worked examples and exam practice.',
                            'visible' => 1
                        ],
                        [
                            'name' => 'Practical and Skills Centre',
                            'summary' => 'Practical work, data analysis, uncertainties, graphs, programming or mathematical skills as appropriate.',
                            'visible' => 1
                        ],
                        [
                            'name' => 'Past-Paper Practice',
                            'summary' => 'Topic tests, ExamWizard sets and filtered past-paper quizzes.',
                            'visible' => 1
                        ],
                        [
                            'name' => 'Full Papers and Mock Exams',
                            'summary' => 'Timed papers, mock windows, submissions, delayed mark-scheme release and examiner-report reflection.',
                            'visible' => 1
                        ],
                        [
                            'name' => 'Revision and Intervention',
                            'summary' => 'Knowledge organisers, formula practice, common errors, targeted quizzes and personalised remediation.',
                            'visible' => 1
                        ],
                        [
                            'name' => 'Progress and Reports',
                            'summary' => 'Completion summary, quiz analytics, topic accuracy, teacher feedback and student reflection.',
                            'visible' => 1
                        ],
                        [
                            'name' => '99 Teacher Area',
                            'summary' => 'Hidden moderation notes, answer files, import logs, source register, quality-control checklist and release controls.',
                            'visible' => 0
                        ]
                    ],
                    'bankpaths' => [

                    ],
                    'summary' => 'E.A.T Schools course shell for M2 - Mechanics 2. Generated from the approved Pearson Edexcel Moodle architecture.'
                ],
                [
                    'courseid' => 'IAL-MAT-WME03',
                    'fullname' => 'M3 - Mechanics 3',
                    'shortname' => 'IAL-MAT-WME03',
                    'idnumber' => 'PED_IAL_MAT_WME03',
                    'category' => 'PED-IAL-MAT',
                    'visible' => 1,
                    'sections' => [
                        [
                            'name' => '00 Start Here',
                            'summary' => 'Welcome, course guide, navigation, contact method, live-session link, required materials and diagnostic instructions.',
                            'visible' => 1
                        ],
                        [
                            'name' => '01 Specification and Course Map',
                            'summary' => 'Qualification overview, assessment objectives, specification map, command words, formula or data sheets and course calendar.',
                            'visible' => 1
                        ],
                        [
                            'name' => '02 Baseline Diagnostic',
                            'summary' => 'Initial diagnostic, prerequisite check, self-evaluation and recommended support pathway.',
                            'visible' => 1
                        ],
                        [
                            'name' => 'Further Kinematics',
                            'summary' => 'Further Kinematics specification content, skills, worked examples and exam practice.',
                            'visible' => 1
                        ],
                        [
                            'name' => 'Elastic Strings and Springs',
                            'summary' => 'Elastic Strings and Springs specification content, skills, worked examples and exam practice.',
                            'visible' => 1
                        ],
                        [
                            'name' => 'Further Dynamics',
                            'summary' => 'Further Dynamics specification content, skills, worked examples and exam practice.',
                            'visible' => 1
                        ],
                        [
                            'name' => 'Circular Motion',
                            'summary' => 'Circular Motion specification content, skills, worked examples and exam practice.',
                            'visible' => 1
                        ],
                        [
                            'name' => 'Rigid-body Statics',
                            'summary' => 'Rigid-body Statics specification content, skills, worked examples and exam practice.',
                            'visible' => 1
                        ],
                        [
                            'name' => 'Practical and Skills Centre',
                            'summary' => 'Practical work, data analysis, uncertainties, graphs, programming or mathematical skills as appropriate.',
                            'visible' => 1
                        ],
                        [
                            'name' => 'Past-Paper Practice',
                            'summary' => 'Topic tests, ExamWizard sets and filtered past-paper quizzes.',
                            'visible' => 1
                        ],
                        [
                            'name' => 'Full Papers and Mock Exams',
                            'summary' => 'Timed papers, mock windows, submissions, delayed mark-scheme release and examiner-report reflection.',
                            'visible' => 1
                        ],
                        [
                            'name' => 'Revision and Intervention',
                            'summary' => 'Knowledge organisers, formula practice, common errors, targeted quizzes and personalised remediation.',
                            'visible' => 1
                        ],
                        [
                            'name' => 'Progress and Reports',
                            'summary' => 'Completion summary, quiz analytics, topic accuracy, teacher feedback and student reflection.',
                            'visible' => 1
                        ],
                        [
                            'name' => '99 Teacher Area',
                            'summary' => 'Hidden moderation notes, answer files, import logs, source register, quality-control checklist and release controls.',
                            'visible' => 0
                        ]
                    ],
                    'bankpaths' => [

                    ],
                    'summary' => 'E.A.T Schools course shell for M3 - Mechanics 3. Generated from the approved Pearson Edexcel Moodle architecture.'
                ],
                [
                    'courseid' => 'IAL-MAT-WST01',
                    'fullname' => 'S1 - Statistics 1',
                    'shortname' => 'IAL-MAT-WST01',
                    'idnumber' => 'PED_IAL_MAT_WST01',
                    'category' => 'PED-IAL-MAT',
                    'visible' => 1,
                    'sections' => [
                        [
                            'name' => '00 Start Here',
                            'summary' => 'Welcome, course guide, navigation, contact method, live-session link, required materials and diagnostic instructions.',
                            'visible' => 1
                        ],
                        [
                            'name' => '01 Specification and Course Map',
                            'summary' => 'Qualification overview, assessment objectives, specification map, command words, formula or data sheets and course calendar.',
                            'visible' => 1
                        ],
                        [
                            'name' => '02 Baseline Diagnostic',
                            'summary' => 'Initial diagnostic, prerequisite check, self-evaluation and recommended support pathway.',
                            'visible' => 1
                        ],
                        [
                            'name' => 'Probability and Statistics Models',
                            'summary' => 'Probability and Statistics Models specification content, skills, worked examples and exam practice.',
                            'visible' => 1
                        ],
                        [
                            'name' => 'Data',
                            'summary' => 'Data specification content, skills, worked examples and exam practice.',
                            'visible' => 1
                        ],
                        [
                            'name' => 'Probability',
                            'summary' => 'Probability specification content, skills, worked examples and exam practice.',
                            'visible' => 1
                        ],
                        [
                            'name' => 'Correlation and Regression',
                            'summary' => 'Correlation and Regression specification content, skills, worked examples and exam practice.',
                            'visible' => 1
                        ],
                        [
                            'name' => 'Random Variables',
                            'summary' => 'Random Variables specification content, skills, worked examples and exam practice.',
                            'visible' => 1
                        ],
                        [
                            'name' => 'Discrete and Normal Distributions',
                            'summary' => 'Discrete and Normal Distributions specification content, skills, worked examples and exam practice.',
                            'visible' => 1
                        ],
                        [
                            'name' => 'Practical and Skills Centre',
                            'summary' => 'Practical work, data analysis, uncertainties, graphs, programming or mathematical skills as appropriate.',
                            'visible' => 1
                        ],
                        [
                            'name' => 'Past-Paper Practice',
                            'summary' => 'Topic tests, ExamWizard sets and filtered past-paper quizzes.',
                            'visible' => 1
                        ],
                        [
                            'name' => 'Full Papers and Mock Exams',
                            'summary' => 'Timed papers, mock windows, submissions, delayed mark-scheme release and examiner-report reflection.',
                            'visible' => 1
                        ],
                        [
                            'name' => 'Revision and Intervention',
                            'summary' => 'Knowledge organisers, formula practice, common errors, targeted quizzes and personalised remediation.',
                            'visible' => 1
                        ],
                        [
                            'name' => 'Progress and Reports',
                            'summary' => 'Completion summary, quiz analytics, topic accuracy, teacher feedback and student reflection.',
                            'visible' => 1
                        ],
                        [
                            'name' => '99 Teacher Area',
                            'summary' => 'Hidden moderation notes, answer files, import logs, source register, quality-control checklist and release controls.',
                            'visible' => 0
                        ]
                    ],
                    'bankpaths' => [

                    ],
                    'summary' => 'E.A.T Schools course shell for S1 - Statistics 1. Generated from the approved Pearson Edexcel Moodle architecture.'
                ],
                [
                    'courseid' => 'IAL-MAT-WST02',
                    'fullname' => 'S2 - Statistics 2',
                    'shortname' => 'IAL-MAT-WST02',
                    'idnumber' => 'PED_IAL_MAT_WST02',
                    'category' => 'PED-IAL-MAT',
                    'visible' => 1,
                    'sections' => [
                        [
                            'name' => '00 Start Here',
                            'summary' => 'Welcome, course guide, navigation, contact method, live-session link, required materials and diagnostic instructions.',
                            'visible' => 1
                        ],
                        [
                            'name' => '01 Specification and Course Map',
                            'summary' => 'Qualification overview, assessment objectives, specification map, command words, formula or data sheets and course calendar.',
                            'visible' => 1
                        ],
                        [
                            'name' => '02 Baseline Diagnostic',
                            'summary' => 'Initial diagnostic, prerequisite check, self-evaluation and recommended support pathway.',
                            'visible' => 1
                        ],
                        [
                            'name' => 'Binomial and Poisson Distributions',
                            'summary' => 'Binomial and Poisson Distributions specification content, skills, worked examples and exam practice.',
                            'visible' => 1
                        ],
                        [
                            'name' => 'Continuous Random Variables and Distributions',
                            'summary' => 'Continuous Random Variables and Distributions specification content, skills, worked examples and exam practice.',
                            'visible' => 1
                        ],
                        [
                            'name' => 'Samples',
                            'summary' => 'Samples specification content, skills, worked examples and exam practice.',
                            'visible' => 1
                        ],
                        [
                            'name' => 'Hypothesis Tests',
                            'summary' => 'Hypothesis Tests specification content, skills, worked examples and exam practice.',
                            'visible' => 1
                        ],
                        [
                            'name' => 'Practical and Skills Centre',
                            'summary' => 'Practical work, data analysis, uncertainties, graphs, programming or mathematical skills as appropriate.',
                            'visible' => 1
                        ],
                        [
                            'name' => 'Past-Paper Practice',
                            'summary' => 'Topic tests, ExamWizard sets and filtered past-paper quizzes.',
                            'visible' => 1
                        ],
                        [
                            'name' => 'Full Papers and Mock Exams',
                            'summary' => 'Timed papers, mock windows, submissions, delayed mark-scheme release and examiner-report reflection.',
                            'visible' => 1
                        ],
                        [
                            'name' => 'Revision and Intervention',
                            'summary' => 'Knowledge organisers, formula practice, common errors, targeted quizzes and personalised remediation.',
                            'visible' => 1
                        ],
                        [
                            'name' => 'Progress and Reports',
                            'summary' => 'Completion summary, quiz analytics, topic accuracy, teacher feedback and student reflection.',
                            'visible' => 1
                        ],
                        [
                            'name' => '99 Teacher Area',
                            'summary' => 'Hidden moderation notes, answer files, import logs, source register, quality-control checklist and release controls.',
                            'visible' => 0
                        ]
                    ],
                    'bankpaths' => [

                    ],
                    'summary' => 'E.A.T Schools course shell for S2 - Statistics 2. Generated from the approved Pearson Edexcel Moodle architecture.'
                ],
                [
                    'courseid' => 'IAL-MAT-WST03',
                    'fullname' => 'S3 - Statistics 3',
                    'shortname' => 'IAL-MAT-WST03',
                    'idnumber' => 'PED_IAL_MAT_WST03',
                    'category' => 'PED-IAL-MAT',
                    'visible' => 1,
                    'sections' => [
                        [
                            'name' => '00 Start Here',
                            'summary' => 'Welcome, course guide, navigation, contact method, live-session link, required materials and diagnostic instructions.',
                            'visible' => 1
                        ],
                        [
                            'name' => '01 Specification and Course Map',
                            'summary' => 'Qualification overview, assessment objectives, specification map, command words, formula or data sheets and course calendar.',
                            'visible' => 1
                        ],
                        [
                            'name' => '02 Baseline Diagnostic',
                            'summary' => 'Initial diagnostic, prerequisite check, self-evaluation and recommended support pathway.',
                            'visible' => 1
                        ],
                        [
                            'name' => 'Combinations of Random Variables',
                            'summary' => 'Combinations of Random Variables specification content, skills, worked examples and exam practice.',
                            'visible' => 1
                        ],
                        [
                            'name' => 'Sampling',
                            'summary' => 'Sampling specification content, skills, worked examples and exam practice.',
                            'visible' => 1
                        ],
                        [
                            'name' => 'Estimation',
                            'summary' => 'Estimation specification content, skills, worked examples and exam practice.',
                            'visible' => 1
                        ],
                        [
                            'name' => 'Confidence Intervals and Tests',
                            'summary' => 'Confidence Intervals and Tests specification content, skills, worked examples and exam practice.',
                            'visible' => 1
                        ],
                        [
                            'name' => 'Goodness of Fit',
                            'summary' => 'Goodness of Fit specification content, skills, worked examples and exam practice.',
                            'visible' => 1
                        ],
                        [
                            'name' => 'Contingency Tables',
                            'summary' => 'Contingency Tables specification content, skills, worked examples and exam practice.',
                            'visible' => 1
                        ],
                        [
                            'name' => 'Regression and Correlation',
                            'summary' => 'Regression and Correlation specification content, skills, worked examples and exam practice.',
                            'visible' => 1
                        ],
                        [
                            'name' => 'Practical and Skills Centre',
                            'summary' => 'Practical work, data analysis, uncertainties, graphs, programming or mathematical skills as appropriate.',
                            'visible' => 1
                        ],
                        [
                            'name' => 'Past-Paper Practice',
                            'summary' => 'Topic tests, ExamWizard sets and filtered past-paper quizzes.',
                            'visible' => 1
                        ],
                        [
                            'name' => 'Full Papers and Mock Exams',
                            'summary' => 'Timed papers, mock windows, submissions, delayed mark-scheme release and examiner-report reflection.',
                            'visible' => 1
                        ],
                        [
                            'name' => 'Revision and Intervention',
                            'summary' => 'Knowledge organisers, formula practice, common errors, targeted quizzes and personalised remediation.',
                            'visible' => 1
                        ],
                        [
                            'name' => 'Progress and Reports',
                            'summary' => 'Completion summary, quiz analytics, topic accuracy, teacher feedback and student reflection.',
                            'visible' => 1
                        ],
                        [
                            'name' => '99 Teacher Area',
                            'summary' => 'Hidden moderation notes, answer files, import logs, source register, quality-control checklist and release controls.',
                            'visible' => 0
                        ]
                    ],
                    'bankpaths' => [

                    ],
                    'summary' => 'E.A.T Schools course shell for S3 - Statistics 3. Generated from the approved Pearson Edexcel Moodle architecture.'
                ],
                [
                    'courseid' => 'IAL-MAT-WDM11',
                    'fullname' => 'D1 - Decision Mathematics 1',
                    'shortname' => 'IAL-MAT-WDM11',
                    'idnumber' => 'PED_IAL_MAT_WDM11',
                    'category' => 'PED-IAL-MAT',
                    'visible' => 1,
                    'sections' => [
                        [
                            'name' => '00 Start Here',
                            'summary' => 'Welcome, course guide, navigation, contact method, live-session link, required materials and diagnostic instructions.',
                            'visible' => 1
                        ],
                        [
                            'name' => '01 Specification and Course Map',
                            'summary' => 'Qualification overview, assessment objectives, specification map, command words, formula or data sheets and course calendar.',
                            'visible' => 1
                        ],
                        [
                            'name' => '02 Baseline Diagnostic',
                            'summary' => 'Initial diagnostic, prerequisite check, self-evaluation and recommended support pathway.',
                            'visible' => 1
                        ],
                        [
                            'name' => 'Algorithms',
                            'summary' => 'Algorithms specification content, skills, worked examples and exam practice.',
                            'visible' => 1
                        ],
                        [
                            'name' => 'Graph Algorithms',
                            'summary' => 'Graph Algorithms specification content, skills, worked examples and exam practice.',
                            'visible' => 1
                        ],
                        [
                            'name' => 'Critical Path Analysis',
                            'summary' => 'Critical Path Analysis specification content, skills, worked examples and exam practice.',
                            'visible' => 1
                        ],
                        [
                            'name' => 'Linear Programming',
                            'summary' => 'Linear Programming specification content, skills, worked examples and exam practice.',
                            'visible' => 1
                        ],
                        [
                            'name' => 'Practical and Skills Centre',
                            'summary' => 'Practical work, data analysis, uncertainties, graphs, programming or mathematical skills as appropriate.',
                            'visible' => 1
                        ],
                        [
                            'name' => 'Past-Paper Practice',
                            'summary' => 'Topic tests, ExamWizard sets and filtered past-paper quizzes.',
                            'visible' => 1
                        ],
                        [
                            'name' => 'Full Papers and Mock Exams',
                            'summary' => 'Timed papers, mock windows, submissions, delayed mark-scheme release and examiner-report reflection.',
                            'visible' => 1
                        ],
                        [
                            'name' => 'Revision and Intervention',
                            'summary' => 'Knowledge organisers, formula practice, common errors, targeted quizzes and personalised remediation.',
                            'visible' => 1
                        ],
                        [
                            'name' => 'Progress and Reports',
                            'summary' => 'Completion summary, quiz analytics, topic accuracy, teacher feedback and student reflection.',
                            'visible' => 1
                        ],
                        [
                            'name' => '99 Teacher Area',
                            'summary' => 'Hidden moderation notes, answer files, import logs, source register, quality-control checklist and release controls.',
                            'visible' => 0
                        ]
                    ],
                    'bankpaths' => [

                    ],
                    'summary' => 'E.A.T Schools course shell for D1 - Decision Mathematics 1. Generated from the approved Pearson Edexcel Moodle architecture.'
                ],
                [
                    'courseid' => 'IAL-MAT-QB',
                    'fullname' => 'IAL Mathematics - Master Question Bank',
                    'shortname' => 'IAL-MAT-QB',
                    'idnumber' => 'PED_IAL_MAT_QB',
                    'category' => 'PED-ADMIN-QB',
                    'visible' => 0,
                    'sections' => [
                        [
                            'name' => '00 Bank Administration',
                            'summary' => 'Administration and operating rules for IAL Mathematics.',
                            'visible' => 1
                        ],
                        [
                            'name' => '01 Import Staging',
                            'summary' => 'New XML batches remain here until checked.',
                            'visible' => 1
                        ],
                        [
                            'name' => '02 Review and Moderation',
                            'summary' => 'Scientific, mathematical, classification and rendering review.',
                            'visible' => 1
                        ],
                        [
                            'name' => '03 Approved Question Collections',
                            'summary' => 'Only approved question sets may be used in live quizzes.',
                            'visible' => 1
                        ],
                        [
                            'name' => '04 Retired and Archived Questions',
                            'summary' => 'Superseded or specification-retired content.',
                            'visible' => 1
                        ],
                        [
                            'name' => '05 Import Logs and Quality Control',
                            'summary' => 'Batch logs, duplicate checks, reviewer records and corrections.',
                            'visible' => 1
                        ],
                        [
                            'name' => '06 Backup and Release',
                            'summary' => 'Pre-import backups, release versions and rollback records.',
                            'visible' => 1
                        ],
                        [
                            'name' => '99 Teacher Area',
                            'summary' => 'Hidden bank manager notes and protected source references.',
                            'visible' => 0
                        ]
                    ],
                    'bankpaths' => [
                        [
                            'WMA11',
                            'Algebra and Functions'
                        ],
                        [
                            'WMA11',
                            'Algebra and Functions',
                            'Practice'
                        ],
                        [
                            'WMA11',
                            'Algebra and Functions',
                            'Exam-style'
                        ],
                        [
                            'WMA11',
                            'Algebra and Functions',
                            'Full-paper source questions'
                        ],
                        [
                            'WMA11',
                            'Coordinate Geometry'
                        ],
                        [
                            'WMA11',
                            'Coordinate Geometry',
                            'Practice'
                        ],
                        [
                            'WMA11',
                            'Coordinate Geometry',
                            'Exam-style'
                        ],
                        [
                            'WMA11',
                            'Coordinate Geometry',
                            'Full-paper source questions'
                        ],
                        [
                            'WMA11',
                            'Trigonometry'
                        ],
                        [
                            'WMA11',
                            'Trigonometry',
                            'Practice'
                        ],
                        [
                            'WMA11',
                            'Trigonometry',
                            'Exam-style'
                        ],
                        [
                            'WMA11',
                            'Trigonometry',
                            'Full-paper source questions'
                        ],
                        [
                            'WMA11',
                            'Differentiation'
                        ],
                        [
                            'WMA11',
                            'Differentiation',
                            'Practice'
                        ],
                        [
                            'WMA11',
                            'Differentiation',
                            'Exam-style'
                        ],
                        [
                            'WMA11',
                            'Differentiation',
                            'Full-paper source questions'
                        ],
                        [
                            'WMA11',
                            'Integration'
                        ],
                        [
                            'WMA11',
                            'Integration',
                            'Practice'
                        ],
                        [
                            'WMA11',
                            'Integration',
                            'Exam-style'
                        ],
                        [
                            'WMA11',
                            'Integration',
                            'Full-paper source questions'
                        ],
                        [
                            'WMA12',
                            'Proof'
                        ],
                        [
                            'WMA12',
                            'Proof',
                            'Practice'
                        ],
                        [
                            'WMA12',
                            'Proof',
                            'Exam-style'
                        ],
                        [
                            'WMA12',
                            'Proof',
                            'Full-paper source questions'
                        ],
                        [
                            'WMA12',
                            'Algebra and Functions'
                        ],
                        [
                            'WMA12',
                            'Algebra and Functions',
                            'Practice'
                        ],
                        [
                            'WMA12',
                            'Algebra and Functions',
                            'Exam-style'
                        ],
                        [
                            'WMA12',
                            'Algebra and Functions',
                            'Full-paper source questions'
                        ],
                        [
                            'WMA12',
                            'Coordinate Geometry'
                        ],
                        [
                            'WMA12',
                            'Coordinate Geometry',
                            'Practice'
                        ],
                        [
                            'WMA12',
                            'Coordinate Geometry',
                            'Exam-style'
                        ],
                        [
                            'WMA12',
                            'Coordinate Geometry',
                            'Full-paper source questions'
                        ],
                        [
                            'WMA12',
                            'Sequences and Series'
                        ],
                        [
                            'WMA12',
                            'Sequences and Series',
                            'Practice'
                        ],
                        [
                            'WMA12',
                            'Sequences and Series',
                            'Exam-style'
                        ],
                        [
                            'WMA12',
                            'Sequences and Series',
                            'Full-paper source questions'
                        ],
                        [
                            'WMA12',
                            'Exponentials and Logarithms'
                        ],
                        [
                            'WMA12',
                            'Exponentials and Logarithms',
                            'Practice'
                        ],
                        [
                            'WMA12',
                            'Exponentials and Logarithms',
                            'Exam-style'
                        ],
                        [
                            'WMA12',
                            'Exponentials and Logarithms',
                            'Full-paper source questions'
                        ],
                        [
                            'WMA12',
                            'Trigonometry'
                        ],
                        [
                            'WMA12',
                            'Trigonometry',
                            'Practice'
                        ],
                        [
                            'WMA12',
                            'Trigonometry',
                            'Exam-style'
                        ],
                        [
                            'WMA12',
                            'Trigonometry',
                            'Full-paper source questions'
                        ],
                        [
                            'WMA12',
                            'Differentiation'
                        ],
                        [
                            'WMA12',
                            'Differentiation',
                            'Practice'
                        ],
                        [
                            'WMA12',
                            'Differentiation',
                            'Exam-style'
                        ],
                        [
                            'WMA12',
                            'Differentiation',
                            'Full-paper source questions'
                        ],
                        [
                            'WMA12',
                            'Integration'
                        ],
                        [
                            'WMA12',
                            'Integration',
                            'Practice'
                        ],
                        [
                            'WMA12',
                            'Integration',
                            'Exam-style'
                        ],
                        [
                            'WMA12',
                            'Integration',
                            'Full-paper source questions'
                        ],
                        [
                            'WMA13',
                            'Algebra and Functions'
                        ],
                        [
                            'WMA13',
                            'Algebra and Functions',
                            'Practice'
                        ],
                        [
                            'WMA13',
                            'Algebra and Functions',
                            'Exam-style'
                        ],
                        [
                            'WMA13',
                            'Algebra and Functions',
                            'Full-paper source questions'
                        ],
                        [
                            'WMA13',
                            'Trigonometry'
                        ],
                        [
                            'WMA13',
                            'Trigonometry',
                            'Practice'
                        ],
                        [
                            'WMA13',
                            'Trigonometry',
                            'Exam-style'
                        ],
                        [
                            'WMA13',
                            'Trigonometry',
                            'Full-paper source questions'
                        ],
                        [
                            'WMA13',
                            'Exponentials and Logarithms'
                        ],
                        [
                            'WMA13',
                            'Exponentials and Logarithms',
                            'Practice'
                        ],
                        [
                            'WMA13',
                            'Exponentials and Logarithms',
                            'Exam-style'
                        ],
                        [
                            'WMA13',
                            'Exponentials and Logarithms',
                            'Full-paper source questions'
                        ],
                        [
                            'WMA13',
                            'Differentiation'
                        ],
                        [
                            'WMA13',
                            'Differentiation',
                            'Practice'
                        ],
                        [
                            'WMA13',
                            'Differentiation',
                            'Exam-style'
                        ],
                        [
                            'WMA13',
                            'Differentiation',
                            'Full-paper source questions'
                        ],
                        [
                            'WMA13',
                            'Integration'
                        ],
                        [
                            'WMA13',
                            'Integration',
                            'Practice'
                        ],
                        [
                            'WMA13',
                            'Integration',
                            'Exam-style'
                        ],
                        [
                            'WMA13',
                            'Integration',
                            'Full-paper source questions'
                        ],
                        [
                            'WMA13',
                            'Numerical Methods'
                        ],
                        [
                            'WMA13',
                            'Numerical Methods',
                            'Practice'
                        ],
                        [
                            'WMA13',
                            'Numerical Methods',
                            'Exam-style'
                        ],
                        [
                            'WMA13',
                            'Numerical Methods',
                            'Full-paper source questions'
                        ],
                        [
                            'WMA14',
                            'Proof'
                        ],
                        [
                            'WMA14',
                            'Proof',
                            'Practice'
                        ],
                        [
                            'WMA14',
                            'Proof',
                            'Exam-style'
                        ],
                        [
                            'WMA14',
                            'Proof',
                            'Full-paper source questions'
                        ],
                        [
                            'WMA14',
                            'Algebra and Functions'
                        ],
                        [
                            'WMA14',
                            'Algebra and Functions',
                            'Practice'
                        ],
                        [
                            'WMA14',
                            'Algebra and Functions',
                            'Exam-style'
                        ],
                        [
                            'WMA14',
                            'Algebra and Functions',
                            'Full-paper source questions'
                        ],
                        [
                            'WMA14',
                            'Coordinate Geometry'
                        ],
                        [
                            'WMA14',
                            'Coordinate Geometry',
                            'Practice'
                        ],
                        [
                            'WMA14',
                            'Coordinate Geometry',
                            'Exam-style'
                        ],
                        [
                            'WMA14',
                            'Coordinate Geometry',
                            'Full-paper source questions'
                        ],
                        [
                            'WMA14',
                            'Binomial Expansion'
                        ],
                        [
                            'WMA14',
                            'Binomial Expansion',
                            'Practice'
                        ],
                        [
                            'WMA14',
                            'Binomial Expansion',
                            'Exam-style'
                        ],
                        [
                            'WMA14',
                            'Binomial Expansion',
                            'Full-paper source questions'
                        ],
                        [
                            'WMA14',
                            'Differentiation'
                        ],
                        [
                            'WMA14',
                            'Differentiation',
                            'Practice'
                        ],
                        [
                            'WMA14',
                            'Differentiation',
                            'Exam-style'
                        ],
                        [
                            'WMA14',
                            'Differentiation',
                            'Full-paper source questions'
                        ],
                        [
                            'WMA14',
                            'Integration'
                        ],
                        [
                            'WMA14',
                            'Integration',
                            'Practice'
                        ],
                        [
                            'WMA14',
                            'Integration',
                            'Exam-style'
                        ],
                        [
                            'WMA14',
                            'Integration',
                            'Full-paper source questions'
                        ],
                        [
                            'WMA14',
                            'Vectors'
                        ],
                        [
                            'WMA14',
                            'Vectors',
                            'Practice'
                        ],
                        [
                            'WMA14',
                            'Vectors',
                            'Exam-style'
                        ],
                        [
                            'WMA14',
                            'Vectors',
                            'Full-paper source questions'
                        ],
                        [
                            'WFM01',
                            'Complex Numbers'
                        ],
                        [
                            'WFM01',
                            'Complex Numbers',
                            'Practice'
                        ],
                        [
                            'WFM01',
                            'Complex Numbers',
                            'Exam-style'
                        ],
                        [
                            'WFM01',
                            'Complex Numbers',
                            'Full-paper source questions'
                        ],
                        [
                            'WFM01',
                            'Roots of Quadratics'
                        ],
                        [
                            'WFM01',
                            'Roots of Quadratics',
                            'Practice'
                        ],
                        [
                            'WFM01',
                            'Roots of Quadratics',
                            'Exam-style'
                        ],
                        [
                            'WFM01',
                            'Roots of Quadratics',
                            'Full-paper source questions'
                        ],
                        [
                            'WFM01',
                            'Numerical Solutions'
                        ],
                        [
                            'WFM01',
                            'Numerical Solutions',
                            'Practice'
                        ],
                        [
                            'WFM01',
                            'Numerical Solutions',
                            'Exam-style'
                        ],
                        [
                            'WFM01',
                            'Numerical Solutions',
                            'Full-paper source questions'
                        ],
                        [
                            'WFM01',
                            'Coordinate Systems'
                        ],
                        [
                            'WFM01',
                            'Coordinate Systems',
                            'Practice'
                        ],
                        [
                            'WFM01',
                            'Coordinate Systems',
                            'Exam-style'
                        ],
                        [
                            'WFM01',
                            'Coordinate Systems',
                            'Full-paper source questions'
                        ],
                        [
                            'WFM01',
                            'Matrices'
                        ],
                        [
                            'WFM01',
                            'Matrices',
                            'Practice'
                        ],
                        [
                            'WFM01',
                            'Matrices',
                            'Exam-style'
                        ],
                        [
                            'WFM01',
                            'Matrices',
                            'Full-paper source questions'
                        ],
                        [
                            'WFM01',
                            'Transformations'
                        ],
                        [
                            'WFM01',
                            'Transformations',
                            'Practice'
                        ],
                        [
                            'WFM01',
                            'Transformations',
                            'Exam-style'
                        ],
                        [
                            'WFM01',
                            'Transformations',
                            'Full-paper source questions'
                        ],
                        [
                            'WFM01',
                            'Series'
                        ],
                        [
                            'WFM01',
                            'Series',
                            'Practice'
                        ],
                        [
                            'WFM01',
                            'Series',
                            'Exam-style'
                        ],
                        [
                            'WFM01',
                            'Series',
                            'Full-paper source questions'
                        ],
                        [
                            'WFM01',
                            'Proof'
                        ],
                        [
                            'WFM01',
                            'Proof',
                            'Practice'
                        ],
                        [
                            'WFM01',
                            'Proof',
                            'Exam-style'
                        ],
                        [
                            'WFM01',
                            'Proof',
                            'Full-paper source questions'
                        ],
                        [
                            'WFM02',
                            'Inequalities'
                        ],
                        [
                            'WFM02',
                            'Inequalities',
                            'Practice'
                        ],
                        [
                            'WFM02',
                            'Inequalities',
                            'Exam-style'
                        ],
                        [
                            'WFM02',
                            'Inequalities',
                            'Full-paper source questions'
                        ],
                        [
                            'WFM02',
                            'Series'
                        ],
                        [
                            'WFM02',
                            'Series',
                            'Practice'
                        ],
                        [
                            'WFM02',
                            'Series',
                            'Exam-style'
                        ],
                        [
                            'WFM02',
                            'Series',
                            'Full-paper source questions'
                        ],
                        [
                            'WFM02',
                            'Further Complex Numbers'
                        ],
                        [
                            'WFM02',
                            'Further Complex Numbers',
                            'Practice'
                        ],
                        [
                            'WFM02',
                            'Further Complex Numbers',
                            'Exam-style'
                        ],
                        [
                            'WFM02',
                            'Further Complex Numbers',
                            'Full-paper source questions'
                        ],
                        [
                            'WFM02',
                            'Differential Equations'
                        ],
                        [
                            'WFM02',
                            'Differential Equations',
                            'Practice'
                        ],
                        [
                            'WFM02',
                            'Differential Equations',
                            'Exam-style'
                        ],
                        [
                            'WFM02',
                            'Differential Equations',
                            'Full-paper source questions'
                        ],
                        [
                            'WFM02',
                            'Maclaurin and Taylor Series'
                        ],
                        [
                            'WFM02',
                            'Maclaurin and Taylor Series',
                            'Practice'
                        ],
                        [
                            'WFM02',
                            'Maclaurin and Taylor Series',
                            'Exam-style'
                        ],
                        [
                            'WFM02',
                            'Maclaurin and Taylor Series',
                            'Full-paper source questions'
                        ],
                        [
                            'WFM02',
                            'Polar Coordinates'
                        ],
                        [
                            'WFM02',
                            'Polar Coordinates',
                            'Practice'
                        ],
                        [
                            'WFM02',
                            'Polar Coordinates',
                            'Exam-style'
                        ],
                        [
                            'WFM02',
                            'Polar Coordinates',
                            'Full-paper source questions'
                        ],
                        [
                            'WFM03',
                            'Hyperbolic Functions'
                        ],
                        [
                            'WFM03',
                            'Hyperbolic Functions',
                            'Practice'
                        ],
                        [
                            'WFM03',
                            'Hyperbolic Functions',
                            'Exam-style'
                        ],
                        [
                            'WFM03',
                            'Hyperbolic Functions',
                            'Full-paper source questions'
                        ],
                        [
                            'WFM03',
                            'Further Coordinate Systems'
                        ],
                        [
                            'WFM03',
                            'Further Coordinate Systems',
                            'Practice'
                        ],
                        [
                            'WFM03',
                            'Further Coordinate Systems',
                            'Exam-style'
                        ],
                        [
                            'WFM03',
                            'Further Coordinate Systems',
                            'Full-paper source questions'
                        ],
                        [
                            'WFM03',
                            'Differentiation'
                        ],
                        [
                            'WFM03',
                            'Differentiation',
                            'Practice'
                        ],
                        [
                            'WFM03',
                            'Differentiation',
                            'Exam-style'
                        ],
                        [
                            'WFM03',
                            'Differentiation',
                            'Full-paper source questions'
                        ],
                        [
                            'WFM03',
                            'Integration'
                        ],
                        [
                            'WFM03',
                            'Integration',
                            'Practice'
                        ],
                        [
                            'WFM03',
                            'Integration',
                            'Exam-style'
                        ],
                        [
                            'WFM03',
                            'Integration',
                            'Full-paper source questions'
                        ],
                        [
                            'WFM03',
                            'Vectors'
                        ],
                        [
                            'WFM03',
                            'Vectors',
                            'Practice'
                        ],
                        [
                            'WFM03',
                            'Vectors',
                            'Exam-style'
                        ],
                        [
                            'WFM03',
                            'Vectors',
                            'Full-paper source questions'
                        ],
                        [
                            'WFM03',
                            'Further Matrix Algebra'
                        ],
                        [
                            'WFM03',
                            'Further Matrix Algebra',
                            'Practice'
                        ],
                        [
                            'WFM03',
                            'Further Matrix Algebra',
                            'Exam-style'
                        ],
                        [
                            'WFM03',
                            'Further Matrix Algebra',
                            'Full-paper source questions'
                        ],
                        [
                            'WME01',
                            'Mathematical Models'
                        ],
                        [
                            'WME01',
                            'Mathematical Models',
                            'Practice'
                        ],
                        [
                            'WME01',
                            'Mathematical Models',
                            'Exam-style'
                        ],
                        [
                            'WME01',
                            'Mathematical Models',
                            'Full-paper source questions'
                        ],
                        [
                            'WME01',
                            'Vectors'
                        ],
                        [
                            'WME01',
                            'Vectors',
                            'Practice'
                        ],
                        [
                            'WME01',
                            'Vectors',
                            'Exam-style'
                        ],
                        [
                            'WME01',
                            'Vectors',
                            'Full-paper source questions'
                        ],
                        [
                            'WME01',
                            'Straight-line Kinematics and Dynamics'
                        ],
                        [
                            'WME01',
                            'Straight-line Kinematics and Dynamics',
                            'Practice'
                        ],
                        [
                            'WME01',
                            'Straight-line Kinematics and Dynamics',
                            'Exam-style'
                        ],
                        [
                            'WME01',
                            'Straight-line Kinematics and Dynamics',
                            'Full-paper source questions'
                        ],
                        [
                            'WME01',
                            'Statics'
                        ],
                        [
                            'WME01',
                            'Statics',
                            'Practice'
                        ],
                        [
                            'WME01',
                            'Statics',
                            'Exam-style'
                        ],
                        [
                            'WME01',
                            'Statics',
                            'Full-paper source questions'
                        ],
                        [
                            'WME01',
                            'Moments'
                        ],
                        [
                            'WME01',
                            'Moments',
                            'Practice'
                        ],
                        [
                            'WME01',
                            'Moments',
                            'Exam-style'
                        ],
                        [
                            'WME01',
                            'Moments',
                            'Full-paper source questions'
                        ],
                        [
                            'WME02',
                            'Kinematics'
                        ],
                        [
                            'WME02',
                            'Kinematics',
                            'Practice'
                        ],
                        [
                            'WME02',
                            'Kinematics',
                            'Exam-style'
                        ],
                        [
                            'WME02',
                            'Kinematics',
                            'Full-paper source questions'
                        ],
                        [
                            'WME02',
                            'Centres of Mass'
                        ],
                        [
                            'WME02',
                            'Centres of Mass',
                            'Practice'
                        ],
                        [
                            'WME02',
                            'Centres of Mass',
                            'Exam-style'
                        ],
                        [
                            'WME02',
                            'Centres of Mass',
                            'Full-paper source questions'
                        ],
                        [
                            'WME02',
                            'Work and Energy'
                        ],
                        [
                            'WME02',
                            'Work and Energy',
                            'Practice'
                        ],
                        [
                            'WME02',
                            'Work and Energy',
                            'Exam-style'
                        ],
                        [
                            'WME02',
                            'Work and Energy',
                            'Full-paper source questions'
                        ],
                        [
                            'WME02',
                            'Collisions'
                        ],
                        [
                            'WME02',
                            'Collisions',
                            'Practice'
                        ],
                        [
                            'WME02',
                            'Collisions',
                            'Exam-style'
                        ],
                        [
                            'WME02',
                            'Collisions',
                            'Full-paper source questions'
                        ],
                        [
                            'WME02',
                            'Statics of Rigid Bodies'
                        ],
                        [
                            'WME02',
                            'Statics of Rigid Bodies',
                            'Practice'
                        ],
                        [
                            'WME02',
                            'Statics of Rigid Bodies',
                            'Exam-style'
                        ],
                        [
                            'WME02',
                            'Statics of Rigid Bodies',
                            'Full-paper source questions'
                        ],
                        [
                            'WME03',
                            'Further Kinematics'
                        ],
                        [
                            'WME03',
                            'Further Kinematics',
                            'Practice'
                        ],
                        [
                            'WME03',
                            'Further Kinematics',
                            'Exam-style'
                        ],
                        [
                            'WME03',
                            'Further Kinematics',
                            'Full-paper source questions'
                        ],
                        [
                            'WME03',
                            'Elastic Strings and Springs'
                        ],
                        [
                            'WME03',
                            'Elastic Strings and Springs',
                            'Practice'
                        ],
                        [
                            'WME03',
                            'Elastic Strings and Springs',
                            'Exam-style'
                        ],
                        [
                            'WME03',
                            'Elastic Strings and Springs',
                            'Full-paper source questions'
                        ],
                        [
                            'WME03',
                            'Further Dynamics'
                        ],
                        [
                            'WME03',
                            'Further Dynamics',
                            'Practice'
                        ],
                        [
                            'WME03',
                            'Further Dynamics',
                            'Exam-style'
                        ],
                        [
                            'WME03',
                            'Further Dynamics',
                            'Full-paper source questions'
                        ],
                        [
                            'WME03',
                            'Circular Motion'
                        ],
                        [
                            'WME03',
                            'Circular Motion',
                            'Practice'
                        ],
                        [
                            'WME03',
                            'Circular Motion',
                            'Exam-style'
                        ],
                        [
                            'WME03',
                            'Circular Motion',
                            'Full-paper source questions'
                        ],
                        [
                            'WME03',
                            'Rigid-body Statics'
                        ],
                        [
                            'WME03',
                            'Rigid-body Statics',
                            'Practice'
                        ],
                        [
                            'WME03',
                            'Rigid-body Statics',
                            'Exam-style'
                        ],
                        [
                            'WME03',
                            'Rigid-body Statics',
                            'Full-paper source questions'
                        ],
                        [
                            'WST01',
                            'Probability and Statistics Models'
                        ],
                        [
                            'WST01',
                            'Probability and Statistics Models',
                            'Practice'
                        ],
                        [
                            'WST01',
                            'Probability and Statistics Models',
                            'Exam-style'
                        ],
                        [
                            'WST01',
                            'Probability and Statistics Models',
                            'Full-paper source questions'
                        ],
                        [
                            'WST01',
                            'Data'
                        ],
                        [
                            'WST01',
                            'Data',
                            'Practice'
                        ],
                        [
                            'WST01',
                            'Data',
                            'Exam-style'
                        ],
                        [
                            'WST01',
                            'Data',
                            'Full-paper source questions'
                        ],
                        [
                            'WST01',
                            'Probability'
                        ],
                        [
                            'WST01',
                            'Probability',
                            'Practice'
                        ],
                        [
                            'WST01',
                            'Probability',
                            'Exam-style'
                        ],
                        [
                            'WST01',
                            'Probability',
                            'Full-paper source questions'
                        ],
                        [
                            'WST01',
                            'Correlation and Regression'
                        ],
                        [
                            'WST01',
                            'Correlation and Regression',
                            'Practice'
                        ],
                        [
                            'WST01',
                            'Correlation and Regression',
                            'Exam-style'
                        ],
                        [
                            'WST01',
                            'Correlation and Regression',
                            'Full-paper source questions'
                        ],
                        [
                            'WST01',
                            'Random Variables'
                        ],
                        [
                            'WST01',
                            'Random Variables',
                            'Practice'
                        ],
                        [
                            'WST01',
                            'Random Variables',
                            'Exam-style'
                        ],
                        [
                            'WST01',
                            'Random Variables',
                            'Full-paper source questions'
                        ],
                        [
                            'WST01',
                            'Discrete and Normal Distributions'
                        ],
                        [
                            'WST01',
                            'Discrete and Normal Distributions',
                            'Practice'
                        ],
                        [
                            'WST01',
                            'Discrete and Normal Distributions',
                            'Exam-style'
                        ],
                        [
                            'WST01',
                            'Discrete and Normal Distributions',
                            'Full-paper source questions'
                        ],
                        [
                            'WST02',
                            'Binomial and Poisson Distributions'
                        ],
                        [
                            'WST02',
                            'Binomial and Poisson Distributions',
                            'Practice'
                        ],
                        [
                            'WST02',
                            'Binomial and Poisson Distributions',
                            'Exam-style'
                        ],
                        [
                            'WST02',
                            'Binomial and Poisson Distributions',
                            'Full-paper source questions'
                        ],
                        [
                            'WST02',
                            'Continuous Random Variables and Distributions'
                        ],
                        [
                            'WST02',
                            'Continuous Random Variables and Distributions',
                            'Practice'
                        ],
                        [
                            'WST02',
                            'Continuous Random Variables and Distributions',
                            'Exam-style'
                        ],
                        [
                            'WST02',
                            'Continuous Random Variables and Distributions',
                            'Full-paper source questions'
                        ],
                        [
                            'WST02',
                            'Samples'
                        ],
                        [
                            'WST02',
                            'Samples',
                            'Practice'
                        ],
                        [
                            'WST02',
                            'Samples',
                            'Exam-style'
                        ],
                        [
                            'WST02',
                            'Samples',
                            'Full-paper source questions'
                        ],
                        [
                            'WST02',
                            'Hypothesis Tests'
                        ],
                        [
                            'WST02',
                            'Hypothesis Tests',
                            'Practice'
                        ],
                        [
                            'WST02',
                            'Hypothesis Tests',
                            'Exam-style'
                        ],
                        [
                            'WST02',
                            'Hypothesis Tests',
                            'Full-paper source questions'
                        ],
                        [
                            'WST03',
                            'Combinations of Random Variables'
                        ],
                        [
                            'WST03',
                            'Combinations of Random Variables',
                            'Practice'
                        ],
                        [
                            'WST03',
                            'Combinations of Random Variables',
                            'Exam-style'
                        ],
                        [
                            'WST03',
                            'Combinations of Random Variables',
                            'Full-paper source questions'
                        ],
                        [
                            'WST03',
                            'Sampling'
                        ],
                        [
                            'WST03',
                            'Sampling',
                            'Practice'
                        ],
                        [
                            'WST03',
                            'Sampling',
                            'Exam-style'
                        ],
                        [
                            'WST03',
                            'Sampling',
                            'Full-paper source questions'
                        ],
                        [
                            'WST03',
                            'Estimation'
                        ],
                        [
                            'WST03',
                            'Estimation',
                            'Practice'
                        ],
                        [
                            'WST03',
                            'Estimation',
                            'Exam-style'
                        ],
                        [
                            'WST03',
                            'Estimation',
                            'Full-paper source questions'
                        ],
                        [
                            'WST03',
                            'Confidence Intervals and Tests'
                        ],
                        [
                            'WST03',
                            'Confidence Intervals and Tests',
                            'Practice'
                        ],
                        [
                            'WST03',
                            'Confidence Intervals and Tests',
                            'Exam-style'
                        ],
                        [
                            'WST03',
                            'Confidence Intervals and Tests',
                            'Full-paper source questions'
                        ],
                        [
                            'WST03',
                            'Goodness of Fit'
                        ],
                        [
                            'WST03',
                            'Goodness of Fit',
                            'Practice'
                        ],
                        [
                            'WST03',
                            'Goodness of Fit',
                            'Exam-style'
                        ],
                        [
                            'WST03',
                            'Goodness of Fit',
                            'Full-paper source questions'
                        ],
                        [
                            'WST03',
                            'Contingency Tables'
                        ],
                        [
                            'WST03',
                            'Contingency Tables',
                            'Practice'
                        ],
                        [
                            'WST03',
                            'Contingency Tables',
                            'Exam-style'
                        ],
                        [
                            'WST03',
                            'Contingency Tables',
                            'Full-paper source questions'
                        ],
                        [
                            'WST03',
                            'Regression and Correlation'
                        ],
                        [
                            'WST03',
                            'Regression and Correlation',
                            'Practice'
                        ],
                        [
                            'WST03',
                            'Regression and Correlation',
                            'Exam-style'
                        ],
                        [
                            'WST03',
                            'Regression and Correlation',
                            'Full-paper source questions'
                        ],
                        [
                            'WDM11',
                            'Algorithms'
                        ],
                        [
                            'WDM11',
                            'Algorithms',
                            'Practice'
                        ],
                        [
                            'WDM11',
                            'Algorithms',
                            'Exam-style'
                        ],
                        [
                            'WDM11',
                            'Algorithms',
                            'Full-paper source questions'
                        ],
                        [
                            'WDM11',
                            'Graph Algorithms'
                        ],
                        [
                            'WDM11',
                            'Graph Algorithms',
                            'Practice'
                        ],
                        [
                            'WDM11',
                            'Graph Algorithms',
                            'Exam-style'
                        ],
                        [
                            'WDM11',
                            'Graph Algorithms',
                            'Full-paper source questions'
                        ],
                        [
                            'WDM11',
                            'Critical Path Analysis'
                        ],
                        [
                            'WDM11',
                            'Critical Path Analysis',
                            'Practice'
                        ],
                        [
                            'WDM11',
                            'Critical Path Analysis',
                            'Exam-style'
                        ],
                        [
                            'WDM11',
                            'Critical Path Analysis',
                            'Full-paper source questions'
                        ],
                        [
                            'WDM11',
                            'Linear Programming'
                        ],
                        [
                            'WDM11',
                            'Linear Programming',
                            'Practice'
                        ],
                        [
                            'WDM11',
                            'Linear Programming',
                            'Exam-style'
                        ],
                        [
                            'WDM11',
                            'Linear Programming',
                            'Full-paper source questions'
                        ]
                    ],
                    'summary' => 'E.A.T Schools course shell for IAL Mathematics - Master Question Bank. Generated from the approved Pearson Edexcel Moodle architecture.'
                ],
                [
                    'courseid' => 'IAL-IT-HUB',
                    'fullname' => 'International Advanced Level Information Technology - Programme Hub',
                    'shortname' => 'IAL-IT-HUB',
                    'idnumber' => 'PED_IAL_IT_HUB',
                    'category' => 'PED-IAL-IT',
                    'visible' => 1,
                    'sections' => [
                        [
                            'name' => '00 Start Here',
                            'summary' => 'Welcome and orientation for the IAL Information Technology programme.',
                            'visible' => 1
                        ],
                        [
                            'name' => '01 Qualification Pathway and Entry Requirements',
                            'summary' => 'Pathway selection, prerequisites, unit combinations and progression guidance.',
                            'visible' => 1
                        ],
                        [
                            'name' => '02 Calendar and Exam Series',
                            'summary' => 'Teaching calendar, January/June/October availability where applicable, deadlines and live-session schedule.',
                            'visible' => 1
                        ],
                        [
                            'name' => '03 Unit Selection and Progress',
                            'summary' => 'Links to unit courses, completion overview and next recommended unit.',
                            'visible' => 1
                        ],
                        [
                            'name' => '04 Live Sessions and Support',
                            'summary' => 'Persistent live-session links, office hours, support clinic and contact method.',
                            'visible' => 1
                        ],
                        [
                            'name' => '05 Overall Reports',
                            'summary' => 'Programme-level progress, mock trend and reflection.',
                            'visible' => 1
                        ],
                        [
                            'name' => '99 Teacher Area',
                            'summary' => 'Hidden administration, moderation, pathway notes and reporting controls.',
                            'visible' => 0
                        ]
                    ],
                    'bankpaths' => [

                    ],
                    'summary' => 'E.A.T Schools course shell for International Advanced Level Information Technology - Programme Hub. Generated from the approved Pearson Edexcel Moodle architecture.'
                ],
                [
                    'courseid' => 'IAL-IT-WIT11',
                    'fullname' => 'IAL Information Technology Unit 1',
                    'shortname' => 'IAL-IT-WIT11',
                    'idnumber' => 'PED_IAL_IT_WIT11',
                    'category' => 'PED-IAL-IT',
                    'visible' => 1,
                    'sections' => [
                        [
                            'name' => '00 Start Here',
                            'summary' => 'Welcome, course guide, navigation, contact method, live-session link, required materials and diagnostic instructions.',
                            'visible' => 1
                        ],
                        [
                            'name' => '01 Specification and Course Map',
                            'summary' => 'Qualification overview, assessment objectives, specification map, command words, formula or data sheets and course calendar.',
                            'visible' => 1
                        ],
                        [
                            'name' => '02 Baseline Diagnostic',
                            'summary' => 'Initial diagnostic, prerequisite check, self-evaluation and recommended support pathway.',
                            'visible' => 1
                        ],
                        [
                            'name' => 'Hardware and Software',
                            'summary' => 'Hardware and Software specification content, practical skills and exam practice.',
                            'visible' => 1
                        ],
                        [
                            'name' => 'Networks',
                            'summary' => 'Networks specification content, practical skills and exam practice.',
                            'visible' => 1
                        ],
                        [
                            'name' => 'Online Environment',
                            'summary' => 'Online Environment specification content, practical skills and exam practice.',
                            'visible' => 1
                        ],
                        [
                            'name' => 'IT Systems',
                            'summary' => 'IT Systems specification content, practical skills and exam practice.',
                            'visible' => 1
                        ],
                        [
                            'name' => 'Data and Databases',
                            'summary' => 'Data and Databases specification content, practical skills and exam practice.',
                            'visible' => 1
                        ],
                        [
                            'name' => 'Wider Issues',
                            'summary' => 'Wider Issues specification content, practical skills and exam practice.',
                            'visible' => 1
                        ],
                        [
                            'name' => 'Practical and Skills Centre',
                            'summary' => 'Practical work, data analysis, uncertainties, graphs, programming or mathematical skills as appropriate.',
                            'visible' => 1
                        ],
                        [
                            'name' => 'Past-Paper Practice',
                            'summary' => 'Topic tests, ExamWizard sets and filtered past-paper quizzes.',
                            'visible' => 1
                        ],
                        [
                            'name' => 'Full Papers and Mock Exams',
                            'summary' => 'Timed papers, mock windows, submissions, delayed mark-scheme release and examiner-report reflection.',
                            'visible' => 1
                        ],
                        [
                            'name' => 'Revision and Intervention',
                            'summary' => 'Knowledge organisers, formula practice, common errors, targeted quizzes and personalised remediation.',
                            'visible' => 1
                        ],
                        [
                            'name' => 'Progress and Reports',
                            'summary' => 'Completion summary, quiz analytics, topic accuracy, teacher feedback and student reflection.',
                            'visible' => 1
                        ],
                        [
                            'name' => '99 Teacher Area',
                            'summary' => 'Hidden moderation notes, answer files, import logs, source register, quality-control checklist and release controls.',
                            'visible' => 0
                        ]
                    ],
                    'bankpaths' => [

                    ],
                    'summary' => 'E.A.T Schools course shell for IAL Information Technology Unit 1. Generated from the approved Pearson Edexcel Moodle architecture.'
                ],
                [
                    'courseid' => 'IAL-IT-WIT12',
                    'fullname' => 'IAL Information Technology Unit 2',
                    'shortname' => 'IAL-IT-WIT12',
                    'idnumber' => 'PED_IAL_IT_WIT12',
                    'category' => 'PED-IAL-IT',
                    'visible' => 1,
                    'sections' => [
                        [
                            'name' => '00 Start Here',
                            'summary' => 'Welcome, course guide, navigation, contact method, live-session link, required materials and diagnostic instructions.',
                            'visible' => 1
                        ],
                        [
                            'name' => '01 Specification and Course Map',
                            'summary' => 'Qualification overview, assessment objectives, specification map, command words, formula or data sheets and course calendar.',
                            'visible' => 1
                        ],
                        [
                            'name' => '02 Baseline Diagnostic',
                            'summary' => 'Initial diagnostic, prerequisite check, self-evaluation and recommended support pathway.',
                            'visible' => 1
                        ],
                        [
                            'name' => 'HTML',
                            'summary' => 'HTML specification content, practical skills and exam practice.',
                            'visible' => 1
                        ],
                        [
                            'name' => 'CSS',
                            'summary' => 'CSS specification content, practical skills and exam practice.',
                            'visible' => 1
                        ],
                        [
                            'name' => 'JavaScript',
                            'summary' => 'JavaScript specification content, practical skills and exam practice.',
                            'visible' => 1
                        ],
                        [
                            'name' => 'Designing Web Pages',
                            'summary' => 'Designing Web Pages specification content, practical skills and exam practice.',
                            'visible' => 1
                        ],
                        [
                            'name' => 'Semantic Web',
                            'summary' => 'Semantic Web specification content, practical skills and exam practice.',
                            'visible' => 1
                        ],
                        [
                            'name' => 'Practical Exam Workflow',
                            'summary' => 'Practical Exam Workflow specification content, practical skills and exam practice.',
                            'visible' => 1
                        ],
                        [
                            'name' => 'Practical and Skills Centre',
                            'summary' => 'Practical work, data analysis, uncertainties, graphs, programming or mathematical skills as appropriate.',
                            'visible' => 1
                        ],
                        [
                            'name' => 'Past-Paper Practice',
                            'summary' => 'Topic tests, ExamWizard sets and filtered past-paper quizzes.',
                            'visible' => 1
                        ],
                        [
                            'name' => 'Full Papers and Mock Exams',
                            'summary' => 'Timed papers, mock windows, submissions, delayed mark-scheme release and examiner-report reflection.',
                            'visible' => 1
                        ],
                        [
                            'name' => 'Revision and Intervention',
                            'summary' => 'Knowledge organisers, formula practice, common errors, targeted quizzes and personalised remediation.',
                            'visible' => 1
                        ],
                        [
                            'name' => 'Progress and Reports',
                            'summary' => 'Completion summary, quiz analytics, topic accuracy, teacher feedback and student reflection.',
                            'visible' => 1
                        ],
                        [
                            'name' => '99 Teacher Area',
                            'summary' => 'Hidden moderation notes, answer files, import logs, source register, quality-control checklist and release controls.',
                            'visible' => 0
                        ]
                    ],
                    'bankpaths' => [

                    ],
                    'summary' => 'E.A.T Schools course shell for IAL Information Technology Unit 2. Generated from the approved Pearson Edexcel Moodle architecture.'
                ],
                [
                    'courseid' => 'IAL-IT-WIT13',
                    'fullname' => 'IAL Information Technology Unit 3',
                    'shortname' => 'IAL-IT-WIT13',
                    'idnumber' => 'PED_IAL_IT_WIT13',
                    'category' => 'PED-IAL-IT',
                    'visible' => 1,
                    'sections' => [
                        [
                            'name' => '00 Start Here',
                            'summary' => 'Welcome, course guide, navigation, contact method, live-session link, required materials and diagnostic instructions.',
                            'visible' => 1
                        ],
                        [
                            'name' => '01 Specification and Course Map',
                            'summary' => 'Qualification overview, assessment objectives, specification map, command words, formula or data sheets and course calendar.',
                            'visible' => 1
                        ],
                        [
                            'name' => '02 Baseline Diagnostic',
                            'summary' => 'Initial diagnostic, prerequisite check, self-evaluation and recommended support pathway.',
                            'visible' => 1
                        ],
                        [
                            'name' => 'Manipulating Data',
                            'summary' => 'Manipulating Data specification content, practical skills and exam practice.',
                            'visible' => 1
                        ],
                        [
                            'name' => 'Enabling Technologies',
                            'summary' => 'Enabling Technologies specification content, practical skills and exam practice.',
                            'visible' => 1
                        ],
                        [
                            'name' => 'IT Systems in Organisations',
                            'summary' => 'IT Systems in Organisations specification content, practical skills and exam practice.',
                            'visible' => 1
                        ],
                        [
                            'name' => 'Systems Development',
                            'summary' => 'Systems Development specification content, practical skills and exam practice.',
                            'visible' => 1
                        ],
                        [
                            'name' => 'Emerging Technologies',
                            'summary' => 'Emerging Technologies specification content, practical skills and exam practice.',
                            'visible' => 1
                        ],
                        [
                            'name' => 'Practical and Skills Centre',
                            'summary' => 'Practical work, data analysis, uncertainties, graphs, programming or mathematical skills as appropriate.',
                            'visible' => 1
                        ],
                        [
                            'name' => 'Past-Paper Practice',
                            'summary' => 'Topic tests, ExamWizard sets and filtered past-paper quizzes.',
                            'visible' => 1
                        ],
                        [
                            'name' => 'Full Papers and Mock Exams',
                            'summary' => 'Timed papers, mock windows, submissions, delayed mark-scheme release and examiner-report reflection.',
                            'visible' => 1
                        ],
                        [
                            'name' => 'Revision and Intervention',
                            'summary' => 'Knowledge organisers, formula practice, common errors, targeted quizzes and personalised remediation.',
                            'visible' => 1
                        ],
                        [
                            'name' => 'Progress and Reports',
                            'summary' => 'Completion summary, quiz analytics, topic accuracy, teacher feedback and student reflection.',
                            'visible' => 1
                        ],
                        [
                            'name' => '99 Teacher Area',
                            'summary' => 'Hidden moderation notes, answer files, import logs, source register, quality-control checklist and release controls.',
                            'visible' => 0
                        ]
                    ],
                    'bankpaths' => [

                    ],
                    'summary' => 'E.A.T Schools course shell for IAL Information Technology Unit 3. Generated from the approved Pearson Edexcel Moodle architecture.'
                ],
                [
                    'courseid' => 'IAL-IT-WIT14',
                    'fullname' => 'IAL Information Technology Unit 4',
                    'shortname' => 'IAL-IT-WIT14',
                    'idnumber' => 'PED_IAL_IT_WIT14',
                    'category' => 'PED-IAL-IT',
                    'visible' => 1,
                    'sections' => [
                        [
                            'name' => '00 Start Here',
                            'summary' => 'Welcome, course guide, navigation, contact method, live-session link, required materials and diagnostic instructions.',
                            'visible' => 1
                        ],
                        [
                            'name' => '01 Specification and Course Map',
                            'summary' => 'Qualification overview, assessment objectives, specification map, command words, formula or data sheets and course calendar.',
                            'visible' => 1
                        ],
                        [
                            'name' => '02 Baseline Diagnostic',
                            'summary' => 'Initial diagnostic, prerequisite check, self-evaluation and recommended support pathway.',
                            'visible' => 1
                        ],
                        [
                            'name' => 'Database-solution Features',
                            'summary' => 'Database-solution Features specification content, practical skills and exam practice.',
                            'visible' => 1
                        ],
                        [
                            'name' => 'Relational Database Concepts',
                            'summary' => 'Relational Database Concepts specification content, practical skills and exam practice.',
                            'visible' => 1
                        ],
                        [
                            'name' => 'Database Solutions',
                            'summary' => 'Database Solutions specification content, practical skills and exam practice.',
                            'visible' => 1
                        ],
                        [
                            'name' => 'Evidence-template Practice',
                            'summary' => 'Evidence-template Practice specification content, practical skills and exam practice.',
                            'visible' => 1
                        ],
                        [
                            'name' => 'Practical and Skills Centre',
                            'summary' => 'Practical work, data analysis, uncertainties, graphs, programming or mathematical skills as appropriate.',
                            'visible' => 1
                        ],
                        [
                            'name' => 'Past-Paper Practice',
                            'summary' => 'Topic tests, ExamWizard sets and filtered past-paper quizzes.',
                            'visible' => 1
                        ],
                        [
                            'name' => 'Full Papers and Mock Exams',
                            'summary' => 'Timed papers, mock windows, submissions, delayed mark-scheme release and examiner-report reflection.',
                            'visible' => 1
                        ],
                        [
                            'name' => 'Revision and Intervention',
                            'summary' => 'Knowledge organisers, formula practice, common errors, targeted quizzes and personalised remediation.',
                            'visible' => 1
                        ],
                        [
                            'name' => 'Progress and Reports',
                            'summary' => 'Completion summary, quiz analytics, topic accuracy, teacher feedback and student reflection.',
                            'visible' => 1
                        ],
                        [
                            'name' => '99 Teacher Area',
                            'summary' => 'Hidden moderation notes, answer files, import logs, source register, quality-control checklist and release controls.',
                            'visible' => 0
                        ]
                    ],
                    'bankpaths' => [

                    ],
                    'summary' => 'E.A.T Schools course shell for IAL Information Technology Unit 4. Generated from the approved Pearson Edexcel Moodle architecture.'
                ],
                [
                    'courseid' => 'IAL-IT-QB',
                    'fullname' => 'IAL Information Technology - Master Question Bank',
                    'shortname' => 'IAL-IT-QB',
                    'idnumber' => 'PED_IAL_IT_QB',
                    'category' => 'PED-ADMIN-QB',
                    'visible' => 0,
                    'sections' => [
                        [
                            'name' => '00 Bank Administration',
                            'summary' => 'Administration and operating rules for IAL Information Technology.',
                            'visible' => 1
                        ],
                        [
                            'name' => '01 Import Staging',
                            'summary' => 'New XML batches remain here until checked.',
                            'visible' => 1
                        ],
                        [
                            'name' => '02 Review and Moderation',
                            'summary' => 'Scientific, mathematical, classification and rendering review.',
                            'visible' => 1
                        ],
                        [
                            'name' => '03 Approved Question Collections',
                            'summary' => 'Only approved question sets may be used in live quizzes.',
                            'visible' => 1
                        ],
                        [
                            'name' => '04 Retired and Archived Questions',
                            'summary' => 'Superseded or specification-retired content.',
                            'visible' => 1
                        ],
                        [
                            'name' => '05 Import Logs and Quality Control',
                            'summary' => 'Batch logs, duplicate checks, reviewer records and corrections.',
                            'visible' => 1
                        ],
                        [
                            'name' => '06 Backup and Release',
                            'summary' => 'Pre-import backups, release versions and rollback records.',
                            'visible' => 1
                        ],
                        [
                            'name' => '99 Teacher Area',
                            'summary' => 'Hidden bank manager notes and protected source references.',
                            'visible' => 0
                        ]
                    ],
                    'bankpaths' => [
                        [
                            'WIT11',
                            'Hardware and Software'
                        ],
                        [
                            'WIT11',
                            'Hardware and Software',
                            'Practice'
                        ],
                        [
                            'WIT11',
                            'Hardware and Software',
                            'Exam-style'
                        ],
                        [
                            'WIT11',
                            'Hardware and Software',
                            'Full-paper source questions'
                        ],
                        [
                            'WIT11',
                            'Networks'
                        ],
                        [
                            'WIT11',
                            'Networks',
                            'Practice'
                        ],
                        [
                            'WIT11',
                            'Networks',
                            'Exam-style'
                        ],
                        [
                            'WIT11',
                            'Networks',
                            'Full-paper source questions'
                        ],
                        [
                            'WIT11',
                            'Online Environment'
                        ],
                        [
                            'WIT11',
                            'Online Environment',
                            'Practice'
                        ],
                        [
                            'WIT11',
                            'Online Environment',
                            'Exam-style'
                        ],
                        [
                            'WIT11',
                            'Online Environment',
                            'Full-paper source questions'
                        ],
                        [
                            'WIT11',
                            'IT Systems'
                        ],
                        [
                            'WIT11',
                            'IT Systems',
                            'Practice'
                        ],
                        [
                            'WIT11',
                            'IT Systems',
                            'Exam-style'
                        ],
                        [
                            'WIT11',
                            'IT Systems',
                            'Full-paper source questions'
                        ],
                        [
                            'WIT11',
                            'Data and Databases'
                        ],
                        [
                            'WIT11',
                            'Data and Databases',
                            'Practice'
                        ],
                        [
                            'WIT11',
                            'Data and Databases',
                            'Exam-style'
                        ],
                        [
                            'WIT11',
                            'Data and Databases',
                            'Full-paper source questions'
                        ],
                        [
                            'WIT11',
                            'Wider Issues'
                        ],
                        [
                            'WIT11',
                            'Wider Issues',
                            'Practice'
                        ],
                        [
                            'WIT11',
                            'Wider Issues',
                            'Exam-style'
                        ],
                        [
                            'WIT11',
                            'Wider Issues',
                            'Full-paper source questions'
                        ],
                        [
                            'WIT12',
                            'HTML'
                        ],
                        [
                            'WIT12',
                            'HTML',
                            'Practice'
                        ],
                        [
                            'WIT12',
                            'HTML',
                            'Exam-style'
                        ],
                        [
                            'WIT12',
                            'HTML',
                            'Full-paper source questions'
                        ],
                        [
                            'WIT12',
                            'CSS'
                        ],
                        [
                            'WIT12',
                            'CSS',
                            'Practice'
                        ],
                        [
                            'WIT12',
                            'CSS',
                            'Exam-style'
                        ],
                        [
                            'WIT12',
                            'CSS',
                            'Full-paper source questions'
                        ],
                        [
                            'WIT12',
                            'JavaScript'
                        ],
                        [
                            'WIT12',
                            'JavaScript',
                            'Practice'
                        ],
                        [
                            'WIT12',
                            'JavaScript',
                            'Exam-style'
                        ],
                        [
                            'WIT12',
                            'JavaScript',
                            'Full-paper source questions'
                        ],
                        [
                            'WIT12',
                            'Designing Web Pages'
                        ],
                        [
                            'WIT12',
                            'Designing Web Pages',
                            'Practice'
                        ],
                        [
                            'WIT12',
                            'Designing Web Pages',
                            'Exam-style'
                        ],
                        [
                            'WIT12',
                            'Designing Web Pages',
                            'Full-paper source questions'
                        ],
                        [
                            'WIT12',
                            'Semantic Web'
                        ],
                        [
                            'WIT12',
                            'Semantic Web',
                            'Practice'
                        ],
                        [
                            'WIT12',
                            'Semantic Web',
                            'Exam-style'
                        ],
                        [
                            'WIT12',
                            'Semantic Web',
                            'Full-paper source questions'
                        ],
                        [
                            'WIT12',
                            'Practical Exam Workflow'
                        ],
                        [
                            'WIT12',
                            'Practical Exam Workflow',
                            'Practice'
                        ],
                        [
                            'WIT12',
                            'Practical Exam Workflow',
                            'Exam-style'
                        ],
                        [
                            'WIT12',
                            'Practical Exam Workflow',
                            'Full-paper source questions'
                        ],
                        [
                            'WIT13',
                            'Manipulating Data'
                        ],
                        [
                            'WIT13',
                            'Manipulating Data',
                            'Practice'
                        ],
                        [
                            'WIT13',
                            'Manipulating Data',
                            'Exam-style'
                        ],
                        [
                            'WIT13',
                            'Manipulating Data',
                            'Full-paper source questions'
                        ],
                        [
                            'WIT13',
                            'Enabling Technologies'
                        ],
                        [
                            'WIT13',
                            'Enabling Technologies',
                            'Practice'
                        ],
                        [
                            'WIT13',
                            'Enabling Technologies',
                            'Exam-style'
                        ],
                        [
                            'WIT13',
                            'Enabling Technologies',
                            'Full-paper source questions'
                        ],
                        [
                            'WIT13',
                            'IT Systems in Organisations'
                        ],
                        [
                            'WIT13',
                            'IT Systems in Organisations',
                            'Practice'
                        ],
                        [
                            'WIT13',
                            'IT Systems in Organisations',
                            'Exam-style'
                        ],
                        [
                            'WIT13',
                            'IT Systems in Organisations',
                            'Full-paper source questions'
                        ],
                        [
                            'WIT13',
                            'Systems Development'
                        ],
                        [
                            'WIT13',
                            'Systems Development',
                            'Practice'
                        ],
                        [
                            'WIT13',
                            'Systems Development',
                            'Exam-style'
                        ],
                        [
                            'WIT13',
                            'Systems Development',
                            'Full-paper source questions'
                        ],
                        [
                            'WIT13',
                            'Emerging Technologies'
                        ],
                        [
                            'WIT13',
                            'Emerging Technologies',
                            'Practice'
                        ],
                        [
                            'WIT13',
                            'Emerging Technologies',
                            'Exam-style'
                        ],
                        [
                            'WIT13',
                            'Emerging Technologies',
                            'Full-paper source questions'
                        ],
                        [
                            'WIT14',
                            'Database-solution Features'
                        ],
                        [
                            'WIT14',
                            'Database-solution Features',
                            'Practice'
                        ],
                        [
                            'WIT14',
                            'Database-solution Features',
                            'Exam-style'
                        ],
                        [
                            'WIT14',
                            'Database-solution Features',
                            'Full-paper source questions'
                        ],
                        [
                            'WIT14',
                            'Relational Database Concepts'
                        ],
                        [
                            'WIT14',
                            'Relational Database Concepts',
                            'Practice'
                        ],
                        [
                            'WIT14',
                            'Relational Database Concepts',
                            'Exam-style'
                        ],
                        [
                            'WIT14',
                            'Relational Database Concepts',
                            'Full-paper source questions'
                        ],
                        [
                            'WIT14',
                            'Database Solutions'
                        ],
                        [
                            'WIT14',
                            'Database Solutions',
                            'Practice'
                        ],
                        [
                            'WIT14',
                            'Database Solutions',
                            'Exam-style'
                        ],
                        [
                            'WIT14',
                            'Database Solutions',
                            'Full-paper source questions'
                        ],
                        [
                            'WIT14',
                            'Evidence-template Practice'
                        ],
                        [
                            'WIT14',
                            'Evidence-template Practice',
                            'Practice'
                        ],
                        [
                            'WIT14',
                            'Evidence-template Practice',
                            'Exam-style'
                        ],
                        [
                            'WIT14',
                            'Evidence-template Practice',
                            'Full-paper source questions'
                        ]
                    ],
                    'summary' => 'E.A.T Schools course shell for IAL Information Technology - Master Question Bank. Generated from the approved Pearson Edexcel Moodle architecture.'
                ]
            ]
        ];
    }
}
