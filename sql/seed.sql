INSERT INTO
    catégories (name, description)
VALUES
    (
        'Web Development',
        'Front-end, back-end and full-stack web technologies.'
    ),
    (
        'Data',
        'SQL, analytics, Python and machine learning.'
    ),
    (
        'Design',
        'UI, UX, prototyping and visual design.'
    ),
    (
        'Marketing',
        'Digital marketing, SEO, social media and advertising.'
    ),
    (
        'Languages',
        'Professional and everyday language learning.'
    ),
    (
        'Cybersecurity',
        'Security basics, networks and ethical hacking.'
    );


INSERT INTO
    courses (
        titre,
        cours_description,
        formateur,
        niveau,
        langue,
        duree_heure,
        prix,
        note_cours,
        nombre_inscrit,
        etat,
        date_publication,
        catégorie_id
    )
VALUES
    (
        'Initiation au HTML et CSS',
        'Construire sa premiere page web responsive de A a Z.',
        'Salma Benali',
        'débutant',
        'fr',
        12.00,
        0.00,
        4.6,
        1840,
        'publie',
        '2026-07-03',
        1
    ),
    (
        'JavaScript pour debutants',
        'Variables, fonctions, DOM et evenements pour bien demarrer.',
        'Youssef El Idrissi',
        'debutant',
        'fr',
        20.0,
        299.00,
        4.7,
        1260,
        'publie',
        '2026-07-03',
        1
    ),
    (
        'React: Build Modern Interfaces',
        'Components, hooks and state management with real projects.',
        'Youssef El Idrissi',
        'intermediaire',
        'en',
        25.5,
        449.00,
        4.5,
        620,
        'publie',
        '2026-09-10',
        1
    ),
    (
        'Node.js and REST APIs',
        'Design and secure a REST API with Express and MySQL.',
        'Omar Tazi',
        'avance',
        'en',
        30.0,
        549.00,
        4.4,
        310,
        'publie',
        '2026-10-05',
        1
    ),
    (
        'Web Basics in Arabic',
        'HTML, CSS and JavaScript fundamentals, taught in Arabic.',
        'Youssef El Idrissi',
        'debutant',
        'ar',
        15.0,
        0.00,
        4.3,
        980,
        'publie',
        '2026-08-12',
        1
    ),
    (
        'SQL et analyse de donnees',
        'Ecrire des requetes SELECT, JOIN et GROUP BY sur des cas reels.',
        'Reda Alaoui',
        'debutant',
        'fr',
        14.0,
        0.00,
        4.8,
        2100,
        'publie',
        '2026-06-28',
        2
    ),
    (
        'Python for Data Analysis',
        'Pandas, NumPy and visualization on real datasets.',
        'Nadia Berrada',
        'intermediaire',
        'en',
        28.0,
        499.00,
        4.6,
        740,
        'publie',
        '2026-08-20',
        2
    ),
    (
        'Machine Learning in Practice',
        'Train, evaluate and deploy your first predictive models.',
        'Nadia Berrada',
        'avance',
        'en',
        35.0,
        649.00,
        4.5,
        270,
        'publie',
        '2026-11-02',
        2
    ),
    (
        'Excel Data Analysis in Arabic',
        'Pivot tables, formulas and dashboards, taught in Arabic.',
        'Reda Alaoui',
        'intermediaire',
        'ar',
        10.0,
        199.00,
        4.2,
        430,
        'publie',
        '2026-09-25',
        2
    ),
    (
        'Principes du design UI',
        'Couleurs, typographie et grilles pour des interfaces claires.',
        'Khadija Amrani',
        'debutant',
        'fr',
        10.0,
        249.00,
        4.5,
        890,
        'publie',
        '2026-07-18',
        3
    ),
    (
        'Figma pour le prototypage',
        'Creer des maquettes interactives et un design system.',
        'Khadija Amrani',
        'intermediaire',
        'fr',
        16.0,
        349.00,
        4.6,
        560,
        'publie',
        '2026-10-14',
        3
    ),
    (
        'UX Research Methods',
        'Interviews, usability tests and turning insights into decisions.',
        'Khadija Amrani',
        'avance',
        'en',
        18.0,
        449.00,
        DEFAULT,
        45,
        'publie',
        '2026-12-01',
        3
    ),
    (
        'Introduction to Motion Design',
        'Animate interfaces and logos with simple, reusable techniques.',
        'Salma Benali',
        'intermediaire',
        'en',
        12.0,
        399.00,
        DEFAULT,
        0,
        'brouillon',
        DEFAULT,
        3
    ),
    (
        'Marketing digital pour debutants',
        'Strategie, reseaux sociaux et publicite en ligne.',
        'Hamza Lahlou',
        'debutant',
        'fr',
        12.0,
        0.00,
        4.4,
        1520,
        'publie',
        '2026-07-27',
        4
    ),
    (
        'SEO Fundamentals',
        'Keyword research, on-page SEO and link building basics.',
        'Hamza Lahlou',
        'intermediaire',
        'en',
        14.0,
        299.00,
        4.3,
        410,
        'publie',
        '2026-09-03',
        4
    ),
    (
        'Social Media Marketing in Arabic',
        'Plan content and grow audiences on social platforms, in Arabic.',
        'Hamza Lahlou',
        'debutant',
        'ar',
        11.0,
        199.00,
        4.1,
        650,
        'publie',
        '2026-10-21',
        4
    ),
    (
        'Publicite en ligne avancee',
        'Optimiser des campagnes Google Ads et Meta Ads.',
        'Hamza Lahlou',
        'avance',
        'fr',
        20.0,
        499.00,
        DEFAULT,
        0,
        'brouillon',
        NULL,
        4
    ),
    (
        'Anglais professionnel',
        'Vocabulaire et communication pour le monde du travail.',
        'Imane Chraibi',
        'intermediaire',
        'fr',
        24.0,
        299.00,
        4.5,
        780,
        'publie',
        '2026-08-05',
        5
    ),
    (
        'French for Business',
        'Write emails and run meetings in professional French.',
        'Imane Chraibi',
        'debutant',
        'en',
        16.0,
        349.00,
        4.2,
        190,
        'publie',
        '2026-09-17',
        5
    ),
    (
        'Business Arabic',
        'Formal Arabic for the workplace, taught in Arabic.',
        'Imane Chraibi',
        'intermediaire',
        'ar',
        15.0,
        299.00,
        NULL,
        0,
        'brouillon',
        NULL,
        5
    ),
    (
        'Spanish Quick Start',
        'Greetings, travel and everyday phrases to get by in Spanish.',
        'Imane Chraibi',
        'debutant',
        'en',
        8.0,
        0.00,
        4.0,
        1310,
        'publie',
        '2026-11-12',
        5
    ),
    (
        'Cybersecurite pour tous',
        'Mots de passe, phishing et bonnes pratiques au quotidien.',
        'Omar Tazi',
        'debutant',
        'fr',
        8.0,
        199.00,
        4.5,
        870,
        'publie',
        '2026-08-30',
        6
    ),
    (
        'Network Security Fundamentals',
        'Firewalls, VPNs and securing small networks.',
        'Omar Tazi',
        'intermediaire',
        'en',
        22.0,
        449.00,
        4.3,
        240,
        'publie',
        '2026-10-28',
        6
    ),
    (
        'Ethical Hacking Bootcamp',
        'Penetration testing methodology with hands-on labs.',
        'Reda Alaoui',
        'avance',
        'en',
        40.0,
        699.00,
        NULL,
        0,
        'brouillon',
        NULL,
        6
    ),
     (
        'Cybersecurite pour tous',
        'Mots de passe, phishing et bonnes pratiques au quotidien.',
        'Omar Tazi',
        'débutant',
        'fr',
        8.0,
        199.00,
        4.5,
        870,
        'publie',
        '2026-08-30',
        6
    ),
    (
        'Secure Coding Practices',
        'Avoid the most common vulnerabilities when writing web code.',
        'Reda Alaoui',
        'avance',
        'en',
        18.0,
        549.00,
        4.4,
        150,
        'publie',
        '2026-11-24',
        6
    );

-- Jour 2
INSERT INTO
    users (nom, email, password_hash, role_user)
VALUES
    (
        'Admin SkillNest',
        'admin@skillnest.ma',
        'HASH_ICI',
        'admin'
    );

INSERT INTO
    users (nom, email, password_hash)
VALUES
    ('Amina Benali', 'amina@skillnest.ma', 'HASH_ICI'),
    (
        'Youssef Elami',
        'youssef@skillnest.ma',
        'HASH_ICI'
    ),
    ('Salma Idrissi', 'salma@skillnest.ma', 'HASH_ICI'),
    ('Karim Tazi', 'karim@skillnest.ma', 'HASH_ICI'),
    ('Nadia Berrada', 'nadia@skillnest.ma', 'HASH_ICI'),
    ('Omar Chraibi', 'omar@skillnest.ma', 'HASH_ICI'),
    ('Imane Alaoui', 'imane@skillnest.ma', 'HASH_ICI'),
    ('Mehdi Fassi', 'mehdi@skillnest.ma', 'HASH_ICI');

INSERT INTO lessons (titre, position, duree_lecon, cours_id)
VALUES
    ('Introduction HTML', 1, 30, 26),
    ('Structure HTML', 2, 45, 26),
    ('CSS Basics', 3, 60, 26),

    ('Introduction JavaScript', 1, 30, 27),
    ('Variables et constantes', 2, 45, 27),
    ('Fonctions JavaScript', 3, 60, 27),

    ('Introduction React', 1, 30, 28),
    ('Composants React', 2, 45, 28),
    ('Props et State', 3, 60, 28),

    ('Introduction PHP', 1, 30, 29),
    ('Connexion MySQL', 2, 45, 29),
    ('CRUD avec PHP', 3, 60, 29),

    ('Introduction Node.js', 1, 30, 30),
    ('Créer un serveur', 2, 45, 30),
    ('API REST', 3, 60, 30),

    ('Introduction SQL', 1, 30, 31),
    ('SELECT et WHERE', 2, 45, 31),
    ('JOIN et relations', 3, 60, 31);

INSERT INTO enrollments (user_id, cours_id, progression)
    VALUES  (2, 1, 100),
            (2, 2, 60),
            (2, 3, 20),
            (2, 4, 0),
            (3, 1, 80),
            (3, 2, 40),
            (3, 5, 10),
            (4, 1, 50),
            (4, 3, 30),
            (4, 6, 0),
            (5, 2, 100),
            (5, 4, 75),
            (5, 5, 25),
            (6, 3, 90),
            (6, 6, 45),
            (7, 4, 10),
            (7, 5, 0),
            (8, 1, 20),
            (9, 2, 0),
            (9, 6, 15);










            select courses.cours_id, courses.titre as cours , categories.name as category 
            from courses 
            inner join categories on courses.catgorie_id = categories.id 
            where etat = 'publie' 
            order by categories.id;



select courses.cours_id, courses.titre as cours , categories.name as category from courses inner join categories on courses.catgorie_id = categories.id where courses.etat = 'publie' order by categories.id;
-- mysql> select courses.cours_id, courses.titre as cours , categories.name as category from courses inner join categories on courses.catgorie_id = categories.id where courses.etat = 'publie' order by categories.id;
-- +----------+-----------------------+-----------------+
-- | cours_id | cours                 | category        |
-- +----------+-----------------------+-----------------+
-- |       26 | HTML et CSS           | Web Development |
-- |       27 | JavaScript            | Web Development |
-- |       28 | React                 | Web Development |
-- |       29 | PHP et MySQL          | Web Development |
-- |       30 | Node.js               | Web Development |
-- |       31 | SQL Basics            | Data            |
-- |       32 | Python Data Analysis  | Data            |
-- |       33 | Machine Learning      | Data            |
-- |       34 | Excel Analysis        | Data            |
-- |       36 | UI Design             | Design          |
-- |       37 | Figma                 | Design          |
-- |       38 | UX Research           | Design          |
-- |       40 | Marketing Digital     | Marketing       |
-- |       41 | SEO Fundamentals      | Marketing       |
-- |       42 | Social Media          | Marketing       |
-- |       44 | Anglais Professionnel | Languages       |
-- |       45 | Franais Professionnel | Languages       |
-- |       47 | Spanish Basics        | Languages       |
-- |       48 | Cybersecurity Basics  | Cybersecurity   |
-- |       49 | Network Security      | Cybersecurity   |
-- +----------+-----------------------+-----------------+
-- 20 rows in set (0.00 sec)




mysql> select users.nom as name , users.user_id , courses.titre as lesson , enrollments.progression as progression from enrollments inner join users on enrollments.user_id = users.user_id inner join courses on  enrollments.cours_id = cou
rses.cours_id where users.user_id = 2;
-- +--------------+---------+--------------+-------------+
-- | name         | user_id | lesson       | progression |
-- +--------------+---------+--------------+-------------+
-- | Amina Benali |       2 | HTML et CSS  |         100 |
-- | Amina Benali |       2 | JavaScript   |          60 |
-- | Amina Benali |       2 | React        |          20 |
-- | Amina Benali |       2 | PHP et MySQL |           0 |
-- +--------------+---------+--------------+-------------+
-- 4 rows in set (0.00 sec)
