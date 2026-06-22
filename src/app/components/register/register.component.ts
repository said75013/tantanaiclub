import { Component, inject } from '@angular/core';
import { CommonModule } from '@angular/common';
import { FormsModule } from '@angular/forms';
import { ApiService } from '../../services/api.service';

@Component({
  selector: 'app-register',
  imports: [CommonModule, FormsModule],
  templateUrl: './register.component.html',
  styleUrl: './register.component.css'
})
export class RegisterComponent {
  private api = inject(ApiService);

  form = {
    full_name: '',
    email: '',
    password: '',
    confirmPassword: '',
    phone: '',
    city: 'Tan-Tan',
    level: 'debutant',
    interests: [] as string[],
  };

  submitted = false;
  loading = false;
  errorMsg = '';
  successMsg = '';

  levels = [
    { value: 'debutant',      label: 'Débutant',       desc: 'Je commence à coder' },
    { value: 'intermediaire', label: 'Intermédiaire',   desc: 'Quelques projets perso' },
    { value: 'avance',        label: 'Avancé',          desc: 'Expérience professionnelle' },
    { value: 'expert',        label: 'Expert',          desc: 'Lead / enseignant' },
  ];

  allInterests = [
    'Python', 'Machine Learning', 'Deep Learning', 'NLP',
    'Computer Vision', 'Web Dev', 'Data Science', 'IA Générative',
    'Robotique', 'Cybersécurité',
  ];

  toggleInterest(interest: string) {
    const idx = this.form.interests.indexOf(interest);
    if (idx === -1) {
      this.form.interests.push(interest);
    } else {
      this.form.interests.splice(idx, 1);
    }
  }

  isSelected(interest: string) {
    return this.form.interests.includes(interest);
  }

  submit() {
    this.errorMsg = '';
    if (this.form.password !== this.form.confirmPassword) {
      this.errorMsg = 'Les mots de passe ne correspondent pas.';
      return;
    }
    this.loading = true;
    const { confirmPassword, ...payload } = this.form;
    this.api.registerMember(payload).subscribe({
      next: (res: any) => {
        this.loading = false;
        this.submitted = true;
        this.successMsg = res?.data?.message ?? 'Inscription réussie !';
      },
      error: (err) => {
        this.loading = false;
        this.errorMsg = err?.error?.error ?? 'Erreur lors de l\'inscription. Réessayez.';
      },
    });
  }

  reset() {
    this.submitted = false;
    this.errorMsg = '';
    this.successMsg = '';
    this.form = {
      full_name: '', email: '', password: '', confirmPassword: '',
      phone: '', city: 'Tan-Tan', level: 'debutant', interests: [],
    };
  }
}
