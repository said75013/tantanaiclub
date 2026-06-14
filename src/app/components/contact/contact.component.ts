import { Component } from '@angular/core';
import { CommonModule } from '@angular/common';
import { FormsModule } from '@angular/forms';

@Component({
  selector: 'app-contact',
  imports: [CommonModule, FormsModule],
  templateUrl: './contact.component.html',
  styleUrl: './contact.component.css'
})
export class ContactComponent {
  form = { name: '', email: '', subject: '', message: '' };
  submitted = false;
  loading = false;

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
    setTimeout(() => {
      this.loading = false;
      this.submitted = true;
    }, 1500);
  }

  reset() {
    this.submitted = false;
    this.form = { name: '', email: '', subject: '', message: '' };
  }
}
