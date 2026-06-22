import { Component, inject } from '@angular/core';
import { CommonModule } from '@angular/common';
import { FormsModule } from '@angular/forms';
import { ApiService } from '../../services/api.service';

@Component({
  selector: 'app-contact',
  imports: [CommonModule, FormsModule],
  templateUrl: './contact.component.html',
  styleUrl: './contact.component.css'
})
export class ContactComponent {
  private api = inject(ApiService);

  form = { name: '', email: '', subject: '', message: '' };
  submitted = false;
  loading = false;
  errorMsg = '';

  contactInfos = [
    { icon: '📍', label: 'Adresse', value: 'Tan-Tan, Guelmim-Oued Noun, Maroc' },
    { icon: '📧', label: 'Email', value: 'contact@tantanaiclub.ma' },
    { icon: '📱', label: 'WhatsApp', value: '+212 6XX XXX XXX' },
    { icon: '🕐', label: 'Disponibilité', value: 'Lun – Sam, 09:00 – 21:00' },
  ];

  socials = [
    { name: 'YouTube', icon: '▶️', url: '#' },
    { name: 'LinkedIn', icon: '💼', url: '#' },
    { name: 'Instagram', icon: '📸', url: '#' },
    { name: 'GitHub', icon: '🐙', url: '#' },
    { name: 'Facebook', icon: '📘', url: '#' },
  ];

  subjects = [
    'Rejoindre le club',
    'Information sur les formations',
    'Proposer un projet',
    'Partenariat',
    'Autre',
  ];

  submit() {
    this.loading = true;
    this.errorMsg = '';
    this.api.submitContact(this.form).subscribe({
      next: () => {
        this.loading = false;
        this.submitted = true;
      },
      error: (err) => {
        this.loading = false;
        this.errorMsg = err?.error?.error ?? 'Erreur lors de l\'envoi. Réessayez.';
      },
    });
  }

  reset() {
    this.submitted = false;
    this.errorMsg = '';
    this.form = { name: '', email: '', subject: '', message: '' };
  }
}
