<?php
namespace App\Http\Controllers;

use App\Core\Controller;
use App\Services\AuthService;
use App\Repositories\SavedItemRepository;
use App\Core\Database;

class ProfileController extends Controller
{
    public function index(): string
    {
        $auth = AuthService::getInstance();
        $user = $auth->user();
        $db = Database::getInstance();
        $preferences = $db->fetchOne("SELECT * FROM user_preferences WHERE user_id = ?", [$user['id']]);

        $savedRepo = new SavedItemRepository();
        $savedItems = $savedRepo->getUserSaved($user['id']);

        // Hydrate saved items
        $savedDetails = [];
        foreach ($savedItems as $s) {
            if ($s['item_type'] === 'program') {
                $detail = $db->fetchOne("SELECT p.*, u.name AS uni FROM programs p JOIN universities u ON u.id = p.university_id WHERE p.id = ?", [$s['item_id']]);
            } elseif ($s['item_type'] === 'scholarship') {
                $detail = $db->fetchOne("SELECT * FROM scholarships WHERE id = ?", [$s['item_id']]);
            } else {
                $detail = $db->fetchOne("SELECT * FROM professors WHERE id = ?", [$s['item_id']]);
            }
            if ($detail) {
                $detail['_type'] = $s['item_type'];
                $savedDetails[] = $detail;
            }
        }

        return $this->view('profile.index', [
            'title' => 'My Profile',
            'user' => $user,
            'preferences' => $preferences,
            'savedItems' => $savedDetails,
        ]);
    }


    public function settings(): string
    {
        $auth = AuthService::getInstance();
        return $this->view('profile.settings', [
            'title' => 'Account Settings',
            'user' => $auth->user(),
        ]);
    }

    public function updateProfile(): string
    {
        $this->validateCsrf();
        $auth = AuthService::getInstance();
        $userId = $auth->id();

        $data = $this->validate([
            'name' => 'required|min:2|max:100',
            'email' => 'required|email|max:150',
            'phone' => 'max:30',
        ]);

        $db = Database::getInstance();

        // Check email isn't taken by someone else
        $existing = $db->fetchOne(
            "SELECT id FROM users WHERE email = ? AND id != ?",
            [$data['email'], $userId]
        );
        if ($existing) {
            \App\Core\Response::flash('error', 'That email is already used by another account.');
            return $this->back();
        }

        $db->update('users', [
            'name' => $data['name'],
            'email' => $data['email'],
            'phone' => $data['phone'],
        ], 'id = :id', ['id' => $userId]);

        \App\Core\Response::flash('success', 'Profile updated successfully.');
        return $this->redirect('/settings');
    }

    public function changePassword(): string
    {
        $this->validateCsrf();
        $auth = AuthService::getInstance();
        $userId = $auth->id();

        $current = $_POST['current_password'] ?? '';
        $new = $_POST['new_password'] ?? '';
        $confirm = $_POST['confirm_password'] ?? '';

        if (strlen($new) < 6) {
            \App\Core\Response::flash('error', 'New password must be at least 6 characters.');
            return $this->back();
        }
        if ($new !== $confirm) {
            \App\Core\Response::flash('error', 'New passwords do not match.');
            return $this->back();
        }

        $db = Database::getInstance();
        $user = $db->fetchOne("SELECT password FROM users WHERE id = ?", [$userId]);
        if (!$user || !password_verify($current, $user['password'])) {
            \App\Core\Response::flash('error', 'Current password is incorrect.');
            return $this->back();
        }

        $db->update('users', [
            'password' => password_hash($new, PASSWORD_DEFAULT),
        ], 'id = :id', ['id' => $userId]);

        \App\Core\Response::flash('success', 'Password changed successfully.');
        return $this->redirect('/settings');
    }
}
