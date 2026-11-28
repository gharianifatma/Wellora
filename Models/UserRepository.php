
<?php

require_once __DIR__ . '/User.php';
require_once __DIR__ . '/../config/database.php';

class UserRepository
{
    private PDO $pdo;

    // ==========================================
    // CONNEXION À LA BASE DE DONNÉES
    // ==========================================

    public function __construct()
    {
        $database = new Database();
        $this->pdo = $database->getConnection();
    }

    // ==========================================
    // GESTION DES UTILISATEURS
    // ==========================================

    // Récupérer tous les utilisateurs
    public function getAll(): array
    {
        $sql = "SELECT id, nom, prenom, email, telephone, role, status
                FROM users
                ORDER BY id DESC";

        $stmt = $this->pdo->query($sql);

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // Récupérer un utilisateur par son ID
    public function getById(int $id): ?User
    {
        return $this->find('id', $id);
    }

    // Récupérer un utilisateur par son email
    public function getByEmail(string $email): ?User
    {
        return $this->find('email', $email);
    }

    // Rechercher un utilisateur
    private function find(string $field, int|string $value): ?User
    {
        $allowedFields = ['id', 'email'];

        if (!in_array($field, $allowedFields, true)) {
            throw new InvalidArgumentException('Champ invalide.');
        }

        $sql = "SELECT * FROM users WHERE $field = :value";

        $stmt = $this->pdo->prepare($sql);
        $stmt->execute(['value' => $value]);

        $result = $stmt->fetch(PDO::FETCH_ASSOC);

        if (!$result) {
            return null;
        }

        return new User(
            (int) $result['id'],
            $result['nom'],
            $result['prenom'],
            $result['email'],
            $result['password'],
            $result['telephone'],
            $result['role'],
            $result['status'],
            $result['created_at'],
            $result['updated_at']
        );
    }

    // Vérifier si un email appartient à un autre utilisateur
    public function emailExistsForAnotherUser(
        string $email,
        int $userId
    ): bool {
        $sql = "SELECT COUNT(*) FROM users
                WHERE email = :email
                AND id != :id";

        $stmt = $this->pdo->prepare($sql);

        $stmt->execute([
            'email' => $email,
            'id' => $userId
        ]);

        return (int) $stmt->fetchColumn() > 0;
    }

    // Modifier le profil
    public function updateProfile(User $user): bool
    {
        if ($user->getId() === null) {
            return false;
        }

        $sql = "UPDATE users
                SET nom = :nom,
                    prenom = :prenom,
                    email = :email,
                    telephone = :telephone
                WHERE id = :id
                AND role IN ('student', 'counselor')";

        $stmt = $this->pdo->prepare($sql);

        return $stmt->execute([
            'nom' => $user->getNom(),
            'prenom' => $user->getPrenom(),
            'email' => $user->getEmail(),
            'telephone' => $user->getTelephone(),
            'id' => $user->getId()
        ]);
    }

    // Modifier le statut d'un utilisateur
    public function updateStatus(User $user): bool
    {
        $sql = "UPDATE users
                SET status = :status
                WHERE id = :id
                AND role IN ('student', 'counselor')";

        $stmt = $this->pdo->prepare($sql);

        $stmt->execute([
            'status' => $user->getStatus(),
            'id' => $user->getId()
        ]);

        return $stmt->rowCount() > 0;
    }

    // Supprimer un utilisateur
    public function delete(int $id): bool
    {
        $sql = "DELETE FROM users
                WHERE id = :id
                AND role IN ('student', 'counselor')";

        $stmt = $this->pdo->prepare($sql);

        $stmt->execute(['id' => $id]);

        return $stmt->rowCount() > 0;
    }

    // Modifier le mot de passe
    public function updatePassword(
        int $userId,
        string $password
    ): bool {
        $sql = "UPDATE users
                SET password = :password
                WHERE id = :id
                AND role IN ('student', 'counselor')";

        $stmt = $this->pdo->prepare($sql);

        return $stmt->execute([
            'password' => $password,
            'id' => $userId
        ]);
    }

    // ==========================================
    // GESTION DES PSYCHOLOGUES
    // ==========================================

    public function getAllPsychologues(): array
    {
        $sql = "SELECT
                    u.id,
                    u.nom,
                    u.prenom,
                    u.email,
                    u.telephone,
                    u.status,
                    p.specialite,
                    p.numero_professionnel
                FROM users u
                INNER JOIN psychologues p ON u.id = p.user_id
                WHERE u.role = 'counselor'
                ORDER BY u.id DESC";

        $stmt = $this->pdo->query($sql);

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // ==========================================
    // GESTION DES SESSIONS
    // ==========================================

    // Enregistrer une nouvelle session après connexion réussie
    public function createSession(
        int $userId,
        string $sessionHash,
        ?string $ipAddress,
        ?string $userAgent
    ): bool {

        $sql = "INSERT INTO user_sessions (
                    user_id,
                    session_id_hash,
                    ip_address,
                    user_agent,
                    created_at,
                    ended_at,
                    status
                )
                VALUES (
                    :user_id,
                    :session_hash,
                    :ip_address,
                    :user_agent,
                    NOW(),
                    NULL,
                    'active'
                )";

        $stmt = $this->pdo->prepare($sql);

        return $stmt->execute([
            'user_id' => $userId,
            'session_hash' => $sessionHash,
            'ip_address' => $ipAddress,
            'user_agent' => $userAgent
        ]);
    }

    // Récupérer uniquement les sessions actives
    public function getActiveSessions(): array
    {
        $sql = "SELECT
                    s.id,
                    s.user_id,
                    u.nom,
                    u.prenom,
                    u.email,
                    u.role,
                    s.ip_address,
                    s.user_agent,
                    s.created_at,
                    s.ended_at,
                    s.status
                FROM user_sessions s
                INNER JOIN users u ON u.id = s.user_id
                WHERE s.status = 'active'
                ORDER BY s.created_at DESC";

        return $this->pdo
                    ->query($sql)
                    ->fetchAll(PDO::FETCH_ASSOC);
    }

// Récupérer toutes les sessions
public function getAllSessions(): array
{
    $sql = "SELECT
                s.id,
                s.user_id,
                COALESCE(u.nom, 'Utilisateur inconnu') AS nom,
                COALESCE(u.prenom, 'Inconnu') AS prenom,
                COALESCE(u.email, 'Email indisponible') AS email,
                COALESCE(u.role, 'Inconnu') AS role,
                s.ip_address,
                s.user_agent,
                s.created_at,
                s.ended_at,
                s.status
            FROM user_sessions s
            LEFT JOIN users u ON u.id = s.user_id
            ORDER BY s.created_at DESC";

    $stmt = $this->pdo->query($sql);

    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // Révoquer une session active
    public function revokeSession(int $sessionId): bool
    {
        $sql = "UPDATE user_sessions
                SET status = 'revoked',
                    ended_at = NOW()
                WHERE id = :id
                AND status = 'active'";

        $stmt = $this->pdo->prepare($sql);

        $stmt->execute(['id' => $sessionId]);

        return $stmt->rowCount() > 0;
    }

    // Vérifier si une session est toujours active
    public function isSessionActive(
        int $userId,
        string $sessionHash
    ): bool {
        $sql = "SELECT COUNT(*)
                FROM user_sessions
                WHERE user_id = :user_id
                AND session_id_hash = :session_hash
                AND status = 'active'";

        $stmt = $this->pdo->prepare($sql);

        $stmt->execute([
            'user_id' => $userId,
            'session_hash' => $sessionHash
        ]);

        return (int) $stmt->fetchColumn() > 0;
    }

    // Terminer une session lors de la déconnexion
    public function endSession(string $sessionHash): bool
    {
        $sql = "UPDATE user_sessions
                SET status = 'ended',
                    ended_at = NOW()
                WHERE session_id_hash = :session_hash
                AND status = 'active'";

        $stmt = $this->pdo->prepare($sql);

        $stmt->execute([
            'session_hash' => $sessionHash
        ]);

        return $stmt->rowCount() > 0;
    }
  public function getAllUsersForSessions(): array
{
    $sql = "SELECT
                id,
                email,
                created_at,
                updated_at,
                status
            FROM users
            ORDER BY id DESC";

    $stmt = $this->pdo->query($sql);

    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}
}

